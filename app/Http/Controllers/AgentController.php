<?php

namespace App\Http\Controllers;

use App\Http\Resources\PropertyResource;
use App\Models\Commission;
use App\Models\Lease;
use App\Models\Property;
use App\Services\UploadService;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    protected $uploadService;

    public function __construct(UploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        if (!$user->isAgent()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $activeListings = Property::where('agent_id', $user->id)->where('status', 'active')->count();
        $totalCommission = Commission::where('agent_id', $user->id)->where('status', 'paid')->sum('amount');
        
        $pendingInspections = \App\Models\Inspection::where('agent_id', $user->id)
            ->whereIn('status', ['scheduled', 'checked_in'])
            ->count();

        return response()->json([
            'success' => true,
            'stats' => [
                'active_listings' => $activeListings,
                'total_commission_earned' => (float) $totalCommission,
                'pending_inspections' => $pendingInspections,
            ]
        ]);
    }

    public function leads(Request $request)
    {
        $user = $request->user();
        if (!$user->isAgent()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        // Fetch leases in transaction stages (leads)
        $leads = Lease::where('agent_id', $user->id)
            ->with(['property', 'tenant'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'leads' => $leads,
        ]);
    }

    public function updateLeadStatus(Request $request, $id)
    {
        $request->validate(['status' => ['required', 'string']]);
        
        $lease = Lease::where('agent_id', $request->user()->id)->findOrFail($id);
        $lease->update(['status' => $request->input('status')]);

        return response()->json([
            'success' => true,
            'message' => 'Lead state updated.',
            'lease' => $lease,
        ]);
    }

    public function commissions(Request $request)
    {
        $commissions = Commission::where('agent_id', $request->user()->id)
            ->with('lease.property')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'commissions' => $commissions,
        ]);
    }

    public function portfolio(Request $request)
    {
        $properties = Property::where('agent_id', $request->user()->id)
            ->with('media')
            ->get();

        return PropertyResource::collection($properties);
    }

    public function feeConfig(Request $request, $id)
    {
        $request->validate([
            'agent_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $property = Property::where('agent_id', $request->user()->id)->findOrFail($id);
        $property->update([
            'agent_fee_percent' => $request->input('agent_fee_percent'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Fee configuration updated successfully.',
            'property' => new PropertyResource($property),
        ]);
    }

    public function cameraUpload(Request $request, $id)
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:15360'], // Tier 1 camera proof upload max 15MB
        ]);

        $property = Property::where('agent_id', $request->user()->id)->findOrFail($id);
        
        $upload = $this->uploadService->storeUpload(
            $request->user(),
            $request->file('photo'),
            get_class($property),
            $property->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Photo added via secure camera uploader.',
            'photo_url' => $upload->file_path,
        ]);
    }
}
