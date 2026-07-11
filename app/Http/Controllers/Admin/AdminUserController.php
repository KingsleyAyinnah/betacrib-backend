<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\LedgerEntry;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('kycProfile');

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Role Filter
        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['kycProfile', 'wallet'])->findOrFail($id);
        
        // Fetch user relations
        $properties = [];
        if (in_array($user->role, ['landlord', 'agent'])) {
            $properties = $user->properties()->orderBy('created_at', 'desc')->get();
        }

        $leases = [];
        if ($user->role === 'tenant') {
            $leases = $user->tenantLeases()->with('property')->orderBy('created_at', 'desc')->get();
        } elseif ($user->role === 'landlord') {
            $leases = $user->landlordLeases()->with(['property', 'tenant'])->orderBy('created_at', 'desc')->get();
        }

        $transactions = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.users.show', compact('user', 'properties', 'leases', 'transactions'));
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $oldStatus = $user->status;
        $newStatus = $oldStatus === 'active' ? 'suspended' : 'active';
        
        $user->update(['status' => $newStatus]);

        // Log admin activity
        $adminId = session('admin_id');
        AdminActivityLog::log(
            $adminId, 
            'toggle_user_status', 
            $user, 
            ['old_status' => $oldStatus, 'new_status' => $newStatus]
        );

        return back()->with('success', "User account status updated to {$newStatus} successfully.");
    }

    public function adjustWallet(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $data = $request->validate([
            'type' => ['required', 'string', 'in:credit,debit'],
            'balance_type' => ['required', 'string', 'in:available,escrow,caution'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $adminId = session('admin_id');
        
        try {
            DB::transaction(function () use ($user, $data, $adminId) {
                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                if (!$wallet) {
                    $wallet = Wallet::create([
                        'user_id' => $user->id,
                        'available_balance' => 0.00,
                        'escrow_balance' => 0.00,
                        'caution_balance' => 0.00,
                        'currency' => 'NGN'
                    ]);
                }

                $amount = (float) $data['amount'];
                $field = $data['balance_type'] . '_balance';
                $before = $wallet->$field;

                if ($data['type'] === 'credit') {
                    $wallet->$field += $amount;
                    $direction = 'in';
                } else {
                    if ($wallet->$field < $amount) {
                        throw new \Exception("Insufficient wallet [{$data['balance_type']}] balance for this debit adjustment.");
                    }
                    $wallet->$field -= $amount;
                    $direction = 'out';
                }

                $wallet->save();

                // Create transaction record
                $ref = 'MANUAL_' . strtoupper($data['type']) . '_' . time() . '_' . rand(100, 999);
                $transaction = Transaction::create([
                    'uuid' => Str::uuid(),
                    'user_id' => $user->id,
                    'wallet_id' => $wallet->id,
                    'type' => $data['type'],
                    'category' => 'manual_adjustment',
                    'amount' => $amount,
                    'status' => 'completed',
                    'reference' => $ref,
                    'description' => "Manual admin adjustment: " . $data['reason'],
                ]);

                // Create ledger entry
                LedgerEntry::create([
                    'wallet_id' => $wallet->id,
                    'transaction_id' => $transaction->id,
                    'direction' => $direction,
                    'amount' => $amount,
                    'balance_before' => $before,
                    'balance_after' => $wallet->$field,
                    'description' => "Manual admin {$data['type']} for {$data['balance_type']} balance. Reason: {$data['reason']}",
                ]);

                // Log Activity
                AdminActivityLog::log($adminId, 'manual_wallet_adjust', $user, [
                    'wallet_id' => $wallet->id,
                    'adjustment_type' => $data['type'],
                    'balance_type' => $data['balance_type'],
                    'amount' => $amount,
                    'reason' => $data['reason']
                ]);
            });

            return back()->with('success', "Wallet {$data['balance_type']} balance adjusted successfully.");
        } catch (\Exception $e) {
            return back()->withErrors(['wallet' => $e->getMessage()])->withInput();
        }
    }
}
