<?php

namespace App\Services;

use App\Models\Inspection;
use App\Models\Lease;
use App\Models\LocationLog;
use Illuminate\Support\Facades\DB;

class InspectionService
{
    protected $escrowService;

    public function __construct(EscrowService $escrowService)
    {
        $this->escrowService = $escrowService;
    }

    /**
     * Schedule a new inspection.
     */
    public function schedule(array $data): Inspection
    {
        $lease = Lease::findOrFail($data['lease_id']);

        return Inspection::create([
            'lease_id' => $lease->id,
            'property_id' => $lease->property_id,
            'tenant_id' => $lease->tenant_id,
            'agent_id' => $lease->agent_id ?? $lease->property->agent_id,
            'scheduled_at' => $data['scheduled_at'],
            'status' => 'scheduled',
        ]);
    }

    /**
     * Check-in agent at inspection location.
     */
    public function checkIn(Inspection $inspection, float $lat, float $lng): Inspection
    {
        return DB::transaction(function () use ($inspection, $lat, $lng) {
            $inspection->update([
                'checkin_lat' => $lat,
                'checkin_lng' => $lng,
                'status' => 'checked_in',
            ]);

            // Log coordinates for auditing
            LocationLog::create([
                'user_id' => $inspection->agent_id,
                'property_id' => $inspection->property_id,
                'inspection_id' => $inspection->id,
                'latitude' => $lat,
                'longitude' => $lng,
                'recorded_at' => now(),
            ]);

            return $inspection;
        });
    }

    /**
     * Verify PIN and trigger escrow release.
     */
    public function verifyPinAndComplete(Inspection $inspection, string $pin): array
    {
        return DB::transaction(function () use ($inspection, $pin) {
            $lease = $inspection->lease;
            
            // Check PIN via EscrowService
            if (!$this->escrowService->verifyPin($lease, $pin)) {
                return [
                    'success' => false,
                    'message' => 'Invalid release PIN.',
                ];
            }

            // Release escrow rent/fees
            $this->escrowService->releaseEscrow($lease);

            // Update inspection status
            $inspection->update([
                'status' => 'completed',
                'pin_verified_at' => now(),
            ]);

            return [
                'success' => true,
                'message' => 'PIN verified and escrow released successfully.',
                'inspection' => $inspection,
            ];
        });
    }
}
