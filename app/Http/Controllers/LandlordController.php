<?php

namespace App\Http\Controllers;

use App\Http\Resources\PropertyResource;
use App\Models\Dispute;
use App\Models\Lease;
use App\Models\Property;
use App\Models\TenantScore;
use App\Services\EscrowService;
use Illuminate\Http\Request;

class LandlordController extends Controller
{
    protected $escrowService;

    public function __construct(EscrowService $escrowService)
    {
        $this->escrowService = $escrowService;
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        if (!$user->isLandlord()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $propertyIds = Property::where('landlord_id', $user->id)->pluck('id');

        $portfolioValue = Property::where('landlord_id', $user->id)->sum('rent_amount');
        $activeLeasesCount = Lease::whereIn('property_id', $propertyIds)->where('status', 'active')->count();
        $disputesCount = Dispute::whereIn('lease_id', function($query) use ($user) {
            $query->select('id')->from('leases')->where('landlord_id', $user->id);
        })->where('status', 'open')->count();

        return response()->json([
            'success' => true,
            'stats' => [
                'portfolio_value' => (float) $portfolioValue,
                'active_leases_count' => $activeLeasesCount,
                'open_disputes_count' => $disputesCount,
            ]
        ]);
    }

    public function getProperties(Request $request)
    {
        $properties = Property::where('landlord_id', $request->user()->id)->with('media')->get();
        return PropertyResource::collection($properties);
    }

    public function getLeases(Request $request)
    {
        $leases = Lease::where('landlord_id', $request->user()->id)
            ->with(['property', 'tenant'])
            ->get();

        return response()->json([
            'success' => true,
            'leases' => $leases,
        ]);
    }

    public function getTenantScore(Request $request)
    {
        $request->validate(['phone' => ['required', 'string']]);

        $score = TenantScore::where('phone', $request->input('phone'))->first();

        return response()->json([
            'success' => true,
            'scorecard' => $score ?? [
                'punctuality_score' => 5.0,
                'care_score' => 5.0,
                'trust_score' => 5.0,
                'notes' => 'No historical score recorded. Clean baseline.',
            ]
        ]);
    }

    public function getDisputes(Request $request)
    {
        $disputes = Dispute::whereIn('lease_id', function($query) use ($request) {
            $query->select('id')->from('leases')->where('landlord_id', $request->user()->id);
        })->with(['lease.property', 'user'])->get();

        return response()->json([
            'success' => true,
            'disputes' => $disputes,
        ]);
    }

    public function respondToDispute(Request $request, $id)
    {
        $request->validate(['official_response' => ['required', 'string']]);
        
        $dispute = Dispute::findOrFail($id);
        
        // Ensure landlord owns the lease
        if ($dispute->lease->landlord_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $dispute->update([
            'official_response' => $request->input('official_response'),
            'status' => 'resolved',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dispute response logged.',
            'dispute' => $dispute,
        ]);
    }

    public function resolveCaution(Request $request)
    {
        $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'payout_to_landlord' => ['required', 'numeric', 'min:0'],
        ]);

        $lease = Lease::findOrFail($request->input('lease_id'));

        if ($lease->landlord_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        try {
            $payout = $request->input('payout_to_landlord');
            $this->escrowService->resolveCautionDeposit($lease, $payout);

            return response()->json([
                'success' => true,
                'message' => 'Caution deposit split resolution completed successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function getReviews(Request $request)
    {
        $propertyIds = Property::where('landlord_id', $request->user()->id)->pluck('id');
        $reviews = \App\Models\PropertyReview::whereIn('property_id', $propertyIds)
            ->with(['property', 'tenant'])
            ->get();

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
        ]);
    }

    public function rateTenant(Request $request, $id)
    {
        $request->validate([
            'punctuality_score' => ['required', 'numeric', 'min:1', 'max:5'],
            'care_score' => ['required', 'numeric', 'min:1', 'max:5'],
            'trust_score' => ['required', 'numeric', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string'],
        ]);

        $lease = Lease::findOrFail($id);
        if ($lease->landlord_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $score = TenantScore::updateOrCreate(
            [
                'tenant_id' => $lease->tenant_id,
                'phone' => $lease->tenant->phone,
            ],
            [
                'punctuality_score' => $request->input('punctuality_score'),
                'care_score' => $request->input('care_score'),
                'trust_score' => $request->input('trust_score'),
                'notes' => $request->input('notes'),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Tenant scorecard updated.',
            'scorecard' => $score,
        ]);
    }
}
