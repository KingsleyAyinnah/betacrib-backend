<?php

namespace App\Services;

use App\Models\LedgerEntry;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    /**
     * Lock and fetch a user's wallet.
     */
    public function lockWalletForUser(int $userId): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $userId],
            [
                'available_balance' => 0.00,
                'escrow_balance' => 0.00,
                'caution_balance' => 0.00,
                'currency' => 'NGN'
            ]
        );
    }

    /**
     * Fund available balance (e.g. from Paystack card deposit).
     */
    public function fundWallet(User $user, float $amount, string $reference): Transaction
    {
        return DB::transaction(function () use ($user, $amount, $reference) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = $this->lockWalletForUser($user->id);
                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            }

            $before = $wallet->available_balance;
            $wallet->available_balance += $amount;
            $wallet->save();

            $transaction = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'type' => 'credit',
                'category' => 'deposit',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference,
                'description' => 'Wallet deposit via Paystack',
            ]);

            LedgerEntry::create([
                'wallet_id' => $wallet->id,
                'transaction_id' => $transaction->id,
                'direction' => 'in',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $wallet->available_balance,
                'description' => 'Deposit funding available balance',
            ]);

            return $transaction;
        });
    }

    /**
     * Withdraw available balance.
     */
    public function withdrawWallet(User $user, float $amount, string $reference): Transaction
    {
        return DB::transaction(function () use ($user, $amount, $reference) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->firstOrFail();

            if ($wallet->available_balance < $amount) {
                throw new \Exception('Insufficient available wallet balance.');
            }

            $before = $wallet->available_balance;
            $wallet->available_balance -= $amount;
            $wallet->save();

            $transaction = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'category' => 'withdrawal',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference,
                'description' => 'Wallet withdrawal to bank account',
            ]);

            LedgerEntry::create([
                'wallet_id' => $wallet->id,
                'transaction_id' => $transaction->id,
                'direction' => 'out',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $wallet->available_balance,
                'description' => 'Withdrawal decrementing available balance',
            ]);

            return $transaction;
        });
    }

    /**
     * Move available balance into escrow (Locking rent payment).
     */
    public function lockEscrow(User $tenant, float $amount, string $reference, string $desc = 'Rent escrow locking'): Transaction
    {
        return DB::transaction(function () use ($tenant, $amount, $reference, $desc) {
            $wallet = Wallet::where('user_id', $tenant->id)->lockForUpdate()->firstOrFail();

            if ($wallet->available_balance < $amount) {
                throw new \Exception('Insufficient available balance to fund escrow.');
            }

            $beforeAvail = $wallet->available_balance;
            $beforeEscrow = $wallet->escrow_balance;

            $wallet->available_balance -= $amount;
            $wallet->escrow_balance += $amount;
            $wallet->save();

            $transaction = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $tenant->id,
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'category' => 'escrow_lock',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference,
                'description' => $desc,
            ]);

            // Two ledger logs to represent the balances audit
            LedgerEntry::create([
                'wallet_id' => $wallet->id,
                'transaction_id' => $transaction->id,
                'direction' => 'out',
                'amount' => $amount,
                'balance_before' => $beforeAvail,
                'balance_after' => $wallet->available_balance,
                'description' => 'Debit available balance for escrow lock',
            ]);

            LedgerEntry::create([
                'wallet_id' => $wallet->id,
                'transaction_id' => $transaction->id,
                'direction' => 'in',
                'amount' => $amount,
                'balance_before' => $beforeEscrow,
                'balance_after' => $wallet->escrow_balance,
                'description' => 'Credit escrow balance',
            ]);

            return $transaction;
        });
    }

    /**
     * Move available balance into caution (Locking caution deposit).
     */
    public function lockCaution(User $tenant, float $amount, string $reference): Transaction
    {
        return DB::transaction(function () use ($tenant, $amount, $reference) {
            $wallet = Wallet::where('user_id', $tenant->id)->lockForUpdate()->firstOrFail();

            if ($wallet->available_balance < $amount) {
                throw new \Exception('Insufficient available balance to lock caution deposit.');
            }

            $beforeAvail = $wallet->available_balance;
            $beforeCaution = $wallet->caution_balance;

            $wallet->available_balance -= $amount;
            $wallet->caution_balance += $amount;
            $wallet->save();

            $transaction = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $tenant->id,
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'category' => 'caution_lock',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference,
                'description' => 'Caution deposit lock',
            ]);

            LedgerEntry::create([
                'wallet_id' => $wallet->id,
                'transaction_id' => $transaction->id,
                'direction' => 'out',
                'amount' => $amount,
                'balance_before' => $beforeAvail,
                'balance_after' => $wallet->available_balance,
                'description' => 'Debit available balance for caution lock',
            ]);

            LedgerEntry::create([
                'wallet_id' => $wallet->id,
                'transaction_id' => $transaction->id,
                'direction' => 'in',
                'amount' => $amount,
                'balance_before' => $beforeCaution,
                'balance_after' => $wallet->caution_balance,
                'description' => 'Credit caution balance',
            ]);

            return $transaction;
        });
    }

    /**
     * Transfer funds from source escrow directly to beneficiary available balance.
     */
    public function releaseEscrowToBeneficiary(User $tenant, User $beneficiary, float $amount, string $reference, string $desc = 'Escrow release payout'): Transaction
    {
        return DB::transaction(function () use ($tenant, $beneficiary, $amount, $reference, $desc) {
            $tenantWallet = Wallet::where('user_id', $tenant->id)->lockForUpdate()->firstOrFail();
            $benWallet = Wallet::where('user_id', $beneficiary->id)->lockForUpdate()->first();
            if (!$benWallet) {
                $benWallet = $this->lockWalletForUser($beneficiary->id);
                $benWallet = Wallet::where('user_id', $beneficiary->id)->lockForUpdate()->first();
            }

            if ($tenantWallet->escrow_balance < $amount) {
                throw new \Exception('Insufficient escrow locked balance.');
            }

            // Debit Escrow from tenant
            $tenantEscrowBefore = $tenantWallet->escrow_balance;
            $tenantWallet->escrow_balance -= $amount;
            $tenantWallet->save();

            $tenantTx = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $tenant->id,
                'wallet_id' => $tenantWallet->id,
                'type' => 'debit',
                'category' => 'escrow_release',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference . '_tenant',
                'description' => 'Escrow debit from tenant wallet: ' . $desc,
            ]);

            LedgerEntry::create([
                'wallet_id' => $tenantWallet->id,
                'transaction_id' => $tenantTx->id,
                'direction' => 'out',
                'amount' => $amount,
                'balance_before' => $tenantEscrowBefore,
                'balance_after' => $tenantWallet->escrow_balance,
                'description' => 'Debit tenant escrow balance',
            ]);

            // Credit Available to beneficiary
            $benAvailBefore = $benWallet->available_balance;
            $benWallet->available_balance += $amount;
            $benWallet->save();

            $benTx = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $beneficiary->id,
                'wallet_id' => $benWallet->id,
                'type' => 'credit',
                'category' => 'escrow_release',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference . '_ben',
                'description' => 'Payout credit into available balance: ' . $desc,
            ]);

            LedgerEntry::create([
                'wallet_id' => $benWallet->id,
                'transaction_id' => $benTx->id,
                'direction' => 'in',
                'amount' => $amount,
                'balance_before' => $benAvailBefore,
                'balance_after' => $benWallet->available_balance,
                'description' => 'Credit beneficiary available balance',
            ]);

            return $tenantTx;
        });
    }

    /**
     * Transfer funds from source caution directly to beneficiary available balance.
     */
    public function releaseCautionToBeneficiary(User $tenant, User $beneficiary, float $amount, string $reference, string $desc = 'Caution resolution release'): Transaction
    {
        return DB::transaction(function () use ($tenant, $beneficiary, $amount, $reference, $desc) {
            $tenantWallet = Wallet::where('user_id', $tenant->id)->lockForUpdate()->firstOrFail();
            $benWallet = Wallet::where('user_id', $beneficiary->id)->lockForUpdate()->first();
            if (!$benWallet) {
                $benWallet = $this->lockWalletForUser($beneficiary->id);
                $benWallet = Wallet::where('user_id', $beneficiary->id)->lockForUpdate()->first();
            }

            if ($tenantWallet->caution_balance < $amount) {
                throw new \Exception('Insufficient caution locked balance.');
            }

            // Debit Caution from tenant
            $tenantCautionBefore = $tenantWallet->caution_balance;
            $tenantWallet->caution_balance -= $amount;
            $tenantWallet->save();

            $tenantTx = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $tenant->id,
                'wallet_id' => $tenantWallet->id,
                'type' => 'debit',
                'category' => 'caution_release',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference . '_tenant',
                'description' => 'Caution debit from tenant: ' . $desc,
            ]);

            LedgerEntry::create([
                'wallet_id' => $tenantWallet->id,
                'transaction_id' => $tenantTx->id,
                'direction' => 'out',
                'amount' => $amount,
                'balance_before' => $tenantCautionBefore,
                'balance_after' => $tenantWallet->caution_balance,
                'description' => 'Debit tenant caution balance',
            ]);

            // Credit Available to beneficiary (can be landlord or refunded to tenant available balance)
            $benAvailBefore = $benWallet->available_balance;
            $benWallet->available_balance += $amount;
            $benWallet->save();

            $benTx = Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $beneficiary->id,
                'wallet_id' => $benWallet->id,
                'type' => 'credit',
                'category' => 'caution_release',
                'amount' => $amount,
                'status' => 'completed',
                'reference' => $reference . '_ben',
                'description' => 'Caution credit into available balance: ' . $desc,
            ]);

            LedgerEntry::create([
                'wallet_id' => $benWallet->id,
                'transaction_id' => $benTx->id,
                'direction' => 'in',
                'amount' => $amount,
                'balance_before' => $benAvailBefore,
                'balance_after' => $benWallet->available_balance,
                'description' => 'Credit beneficiary available balance',
            ]);

            return $tenantTx;
        });
    }
}
