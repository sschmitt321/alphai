<?php

namespace App\Services\Assets;

use App\Domain\Entities\User;
use App\Models\Account;
use App\Models\LedgerEntry;
use App\Support\Decimal;
use Illuminate\Support\Facades\DB;

/**
 * Assets Service
 * Handles account balances, deposits, withdrawals, and ledger operations
 */
class AssetsService
{
    /**
     * Get total balance for user across all accounts
     */
    public function getTotalBalance(int $userId, string $currency = 'USDT'): Decimal
    {
        $total = Account::where('user_id', $userId)
            ->where('currency', $currency)
            ->sum('balance');

        return Decimal::of($total ?? 0);
    }

    /**
     * Get account balance
     */
    public function getAccountBalance(int $userId, string $currency = 'USDT', string $type = 'contract'): Decimal
    {
        $account = Account::where('user_id', $userId)
            ->where('currency', $currency)
            ->where('type', $type)
            ->first();

        return $account ? Decimal::of($account->balance) : Decimal::zero();
    }

    /**
     * Credit account (add balance)
     */
    public function credit(int $userId, string $currency, Decimal $amount, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $description = null): LedgerEntry
    {
        return DB::transaction(function () use ($userId, $currency, $amount, $type, $referenceType, $referenceId, $description) {
            $account = Account::firstOrCreate(
                [
                    'user_id' => $userId,
                    'currency' => $currency,
                    'type' => 'contract',
                ],
                [
                    'balance' => 0,
                    'frozen' => 0,
                ]
            );

            $account->increment('balance', $amount->toFloat());
            $account->refresh();

            $ledgerEntry = LedgerEntry::create([
                'user_id' => $userId,
                'account_id' => $account->id,
                'currency' => $currency,
                'amount' => $amount->toFloat(),
                'type' => $type,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description,
                'balance_after' => $account->balance,
            ]);

            return $ledgerEntry;
        });
    }

    /**
     * Debit account (subtract balance)
     */
    public function debit(int $userId, string $currency, Decimal $amount, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $description = null): LedgerEntry
    {
        return DB::transaction(function () use ($userId, $currency, $amount, $type, $referenceType, $referenceId, $description) {
            $account = Account::where('user_id', $userId)
                ->where('currency', $currency)
                ->where('type', 'contract')
                ->lockForUpdate()
                ->firstOrFail();

            if (Decimal::of($account->balance)->isLessThan($amount)) {
                throw new \RuntimeException('Insufficient balance');
            }

            $account->decrement('balance', $amount->toFloat());
            $account->refresh();

            $ledgerEntry = LedgerEntry::create([
                'user_id' => $userId,
                'account_id' => $account->id,
                'currency' => $currency,
                'amount' => -$amount->toFloat(),
                'type' => $type,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description,
                'balance_after' => $account->balance,
            ]);

            return $ledgerEntry;
        });
    }

    /**
     * Get ledger entries for user
     */
    public function getLedgerEntries(int $userId, ?string $type = null, int $limit = 50)
    {
        $query = LedgerEntry::where('user_id', $userId)
            ->orderBy('created_at', 'desc');

        if ($type) {
            $query->where('type', $type);
        }

        return $query->limit($limit)->get();
    }
}

