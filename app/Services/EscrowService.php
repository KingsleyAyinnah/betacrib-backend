<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\Escrow;
use App\Models\Lease;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EscrowService
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Generate release PIN and initialize escrow records.
     */
    public function generateReleasePin(Lease $lease): Escrow
    {
        return DB::transaction(function () use ($lease) {
            $pin = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $totalAmount = $lease->rent_amount;

            $escrow = Escrow::updateOrCreate(
                ['lease_id' => $lease->id],
                [
                    'amount' => $totalAmount,
                    'status' => 'locked',
                    'release_percent' => 0.00,
                    'release_pin' => $pin,
                ]
            );

            return $escrow;
        });
    }

    /**
     * Verify PIN input against lease escrow PIN.
     */
    public function verifyPin(Lease $lease, string $pin): bool
    {
        $escrow = $lease->escrow;
        if (!$escrow || $escrow->status !== 'locked') {
            return false;
        }

        return $escrow->release_pin === $pin;
    }

    /**
     * Perform the actual release split:
     * - Landlord gets (rent_amount - agent_fee - platform_fee)
     * - Agent gets commission (rent_amount * agent_fee_percent / 100)
     */
    public function releaseEscrow(Lease $lease): bool
    {
        return DB::transaction(function () use ($lease) {
            $escrow = $lease->escrow;
            if (!$escrow || $escrow->status !== 'locked') {
                throw new \Exception('Escrow is not in a locked state.');
            }

            $property = $lease->property;
            $tenant = $lease->tenant;
            $landlord = $lease->landlord;
            $agent = $lease->agent;

            $totalAmount = $escrow->amount;
            $agentFeePercent = $property->agent_fee_percent;
            
            $agentCommission = 0.00;
            if ($agent && $agentFeePercent > 0) {
                $agentCommission = ($totalAmount * $agentFeePercent) / 100;
            }

            $landlordPayout = $totalAmount - $agentCommission;
            $referencePrefix = 'ESC_REL_' . $lease->id . '_' . time();

            // 1. Release Rent Payout to Landlord
            $this->walletService->releaseEscrowToBeneficiary(
                $tenant,
                $landlord,
                $landlordPayout,
                $referencePrefix . '_LLD',
                "Rent payout for lease #{$lease->id}"
            );

            // 2. Release Agent Commission if exists
            if ($agentCommission > 0 && $agent) {
                $this->walletService->releaseEscrowToBeneficiary(
                    $tenant,
                    $agent,
                    $agentCommission,
                    $referencePrefix . '_AGT',
                    "Agent commission ({$agentFeePercent}%) for lease #{$lease->id}"
                );

                // Log commission record
                Commission::create([
                    'agent_id' => $agent->id,
                    'lease_id' => $lease->id,
                    'type' => 'percentage',
                    'amount' => $agentCommission,
                    'status' => 'paid',
                ]);
            }

            // Update lease and escrow statuses
            $escrow->update([
                'status' => 'released',
                'release_percent' => 100.00,
                'released_at' => now(),
            ]);

            $lease->update(['status' => 'active']);

            return true;
        });
    }

    /**
     * Lock caution deposit.
     */
    public function lockCautionDeposit(Lease $lease): bool
    {
        $tenant = $lease->tenant;
        $amount = $lease->caution_deposit;

        if ($amount <= 0) {
            return true;
        }

        $reference = 'CAUT_LCK_' . $lease->id . '_' . time();
        $this->walletService->lockCaution($tenant, $amount, $reference);
        return true;
    }

    /**
     * Resolve and release caution deposit:
     * - Refund tenant some amount.
     * - Pay landlord some amount (if properties were damaged).
     */
    public function resolveCautionDeposit(Lease $lease, float $payoutToLandlord): bool
    {
        return DB::transaction(function () use ($lease, $payoutToLandlord) {
            $tenant = $lease->tenant;
            $landlord = $lease->landlord;
            $cautionAmount = $lease->caution_deposit;

            if ($payoutToLandlord > $cautionAmount) {
                throw new \Exception('Landlord payout cannot exceed the total caution deposit.');
            }

            $refundToTenant = $cautionAmount - $payoutToLandlord;
            $referencePrefix = 'CAUT_RES_' . $lease->id . '_' . time();

            // Payout Landlord damages
            if ($payoutToLandlord > 0) {
                $this->walletService->releaseCautionToBeneficiary(
                    $tenant,
                    $landlord,
                    $payoutToLandlord,
                    $referencePrefix . '_LLD',
                    "Caution deposit claim for damages, lease #{$lease->id}"
                );
            }

            // Refund tenant
            if ($refundToTenant > 0) {
                $this->walletService->releaseCautionToBeneficiary(
                    $tenant,
                    $tenant,
                    $refundToTenant,
                    $referencePrefix . '_TNT',
                    "Caution deposit refund, lease #{$lease->id}"
                );
            }

            $lease->update(['status' => 'ended']);
            return true;
        });
    }
}
