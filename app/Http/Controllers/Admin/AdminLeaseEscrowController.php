<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Escrow;
use App\Models\Lease;
use App\Models\LedgerEntry;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\EscrowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminLeaseEscrowController extends Controller
{
    protected $escrowService;

    public function __construct(EscrowService $escrowService)
    {
        $this->escrowService = $escrowService;
    }

    public function leases(Request $request)
    {
        $query = Lease::with(['property', 'tenant', 'landlord']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $leases = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.leases.index', compact('leases'));
    }

    public function showLease($id)
    {
        $lease = Lease::with(['property', 'tenant', 'landlord', 'agent', 'escrow', 'inspections', 'disputes', 'maintenanceTickets'])->findOrFail($id);
        return view('admin.leases.show', compact('lease'));
    }

    public function escrows(Request $request)
    {
        $query = Escrow::with(['lease.tenant', 'lease.landlord', 'lease.property']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $escrows = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.escrows.index', compact('escrows'));
    }

    public function release(Request $request, $id)
    {
        $escrow = Escrow::findOrFail($id);
        $lease = $escrow->lease;

        try {
            $this->escrowService->releaseEscrow($lease);

            $adminId = session('admin_id');
            AdminActivityLog::log($adminId, 'escrow_manual_release', $escrow, [
                'lease_id' => $lease->id,
                'amount' => $escrow->amount
            ]);

            return back()->with('success', 'Escrow funds successfully released split payout to Landlord and Agent.');
        } catch (\Exception $e) {
            return back()->withErrors(['escrow' => $e->getMessage()]);
        }
    }

    public function reverse(Request $request, $id)
    {
        $escrow = Escrow::findOrFail($id);
        $lease = $escrow->lease;
        $tenant = $lease->tenant;

        if ($escrow->status !== 'locked') {
            return back()->withErrors(['escrow' => 'Only locked escrows can be reversed.']);
        }

        try {
            DB::transaction(function () use ($escrow, $lease, $tenant) {
                $wallet = Wallet::where('user_id', $tenant->id)->lockForUpdate()->firstOrFail();

                if ($wallet->escrow_balance < $escrow->amount) {
                    throw new \Exception('Tenant does not have enough escrow balance to perform this reversal.');
                }

                $beforeEscrow = $wallet->escrow_balance;
                $beforeAvail = $wallet->available_balance;

                // Move from Escrow back to Available
                $wallet->escrow_balance -= $escrow->amount;
                $wallet->available_balance += $escrow->amount;
                $wallet->save();

                // Log Transaction
                $ref = 'REV_' . time() . '_' . rand(100, 999);
                $transaction = Transaction::create([
                    'uuid' => Str::uuid(),
                    'user_id' => $tenant->id,
                    'wallet_id' => $wallet->id,
                    'type' => 'credit',
                    'category' => 'escrow_refund',
                    'amount' => $escrow->amount,
                    'status' => 'completed',
                    'reference' => $ref,
                    'description' => "Manual admin escrow reversal for lease #{$lease->id}",
                ]);

                // Ledger logs
                LedgerEntry::create([
                    'wallet_id' => $wallet->id,
                    'transaction_id' => $transaction->id,
                    'direction' => 'out',
                    'amount' => $escrow->amount,
                    'balance_before' => $beforeEscrow,
                    'balance_after' => $wallet->escrow_balance,
                    'description' => 'Debit escrow balance for reversal',
                ]);

                LedgerEntry::create([
                    'wallet_id' => $wallet->id,
                    'transaction_id' => $transaction->id,
                    'direction' => 'in',
                    'amount' => $escrow->amount,
                    'balance_before' => $beforeAvail,
                    'balance_after' => $wallet->available_balance,
                    'description' => 'Credit available balance for reversal',
                ]);

                // Update models
                $escrow->update([
                    'status' => 'refunded',
                ]);

                $lease->update([
                    'status' => 'terminated',
                ]);

                $adminId = session('admin_id');
                AdminActivityLog::log($adminId, 'escrow_manual_reversal', $escrow, [
                    'lease_id' => $lease->id,
                    'amount' => $escrow->amount
                ]);
            });

            return back()->with('success', 'Escrow funds successfully reversed and refunded to tenant available balance.');
        } catch (\Exception $e) {
            return back()->withErrors(['escrow' => $e->getMessage()]);
        }
    }
}
