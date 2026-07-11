<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateLeaseRequest;
use App\Http\Resources\LeaseResource;
use App\Models\Lease;
use App\Models\Property;
use App\Services\EscrowService;
use App\Services\WalletService;
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    protected $walletService;
    protected $escrowService;

    public function __construct(WalletService $walletService, EscrowService $escrowService)
    {
        $this->walletService = $walletService;
        $this->escrowService = $escrowService;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Lease::with(['property', 'tenant', 'landlord', 'agent']);
        
        if ($user->isTenant()) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->isLandlord()) {
            $query->where('landlord_id', $user->id);
        } elseif ($user->isAgent()) {
            $query->where('agent_id', $user->id);
        }

        return LeaseResource::collection($query->get());
    }

    public function show(Request $request, $id)
    {
        $lease = Lease::with(['property', 'tenant', 'landlord', 'agent', 'escrow'])->findOrFail($id);
        return new LeaseResource($lease);
    }

    public function store(CreateLeaseRequest $request)
    {
        $user = $request->user();
        if (!$user->isTenant()) {
            return response()->json(['message' => 'Only tenants can book leases.'], 403);
        }

        $property = Property::findOrFail($request->input('property_id'));

        $lease = Lease::create([
            'property_id' => $property->id,
            'tenant_id' => $user->id,
            'landlord_id' => $property->landlord_id,
            'agent_id' => $property->agent_id,
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'rent_amount' => $property->rent_amount,
            'caution_deposit' => $property->caution_deposit,
            'service_charge' => 0.00, // Optional service charge
            'status' => 'pending_payment',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lease request submitted.',
            'lease' => new LeaseResource($lease),
        ], 201);
    }

    public function fundEscrow(Request $request, $id)
    {
        $lease = Lease::findOrFail($id);
        $user = $request->user();

        if ($lease->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        if ($lease->status !== 'pending_payment') {
            return response()->json(['message' => 'Lease is already funded or active.'], 400);
        }

        try {
            $rentRef = 'RENT_ESC_' . $lease->id . '_' . time();
            $cautRef = 'CAUT_ESC_' . $lease->id . '_' . time();

            // 1. Lock Rent into Escrow bucket
            $this->walletService->lockEscrow($user, $lease->rent_amount, $rentRef, "Lease #{$lease->id} Rent lock");

            // 2. Lock Caution Deposit
            if ($lease->caution_deposit > 0) {
                $this->walletService->lockCaution($user, $lease->caution_deposit, $cautRef);
            }

            // 3. Initialize Escrow record and PIN
            $this->escrowService->generateReleasePin($lease);

            $lease->update(['status' => 'funded']);

            return response()->json([
                'success' => true,
                'message' => 'Lease rent and caution deposit loaded into escrow successfully.',
                'lease' => new LeaseResource($lease),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function generatePin(Request $request, $id)
    {
        $lease = Lease::findOrFail($id);
        $user = $request->user();

        if ($lease->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $escrow = $this->escrowService->generateReleasePin($lease);

        return response()->json([
            'success' => true,
            'release_pin' => $escrow->release_pin,
        ]);
    }

    public function releaseEscrow(Request $request, $id)
    {
        $lease = Lease::findOrFail($id);
        
        // This is typically called by agent/landlord using the PIN, or admin
        $request->validate(['pin' => ['required', 'string', 'size:6']]);

        if (!$this->escrowService->verifyPin($lease, $request->input('pin'))) {
            return response()->json(['message' => 'Invalid escrow release PIN.'], 400);
        }

        try {
            $this->escrowService->releaseEscrow($lease);

            return response()->json([
                'success' => true,
                'message' => 'Rent escrow released to landlord & agent payout splits completed.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function moveIn(Request $request, $id)
    {
        $lease = Lease::findOrFail($id);
        $user = $request->user();

        if ($lease->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $lease->update(['status' => 'active']);

        return response()->json([
            'success' => true,
            'message' => 'Moved into crib successfully. Welcome home!',
        ]);
    }

    public function moveOut(Request $request, $id)
    {
        $lease = Lease::findOrFail($id);
        $user = $request->user();

        if ($lease->landlord_id !== $user->id && $lease->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $lease->update(['status' => 'ended']);

        return response()->json([
            'success' => true,
            'message' => 'Move-out initiated. Caution deposit resolution pending.',
        ]);
    }
}
