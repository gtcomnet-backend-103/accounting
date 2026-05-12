<?php

namespace Greenmind\Accounting\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Greenmind\Accounting\Models\Account;
use Greenmind\Accounting\Models\JournalEntry;

class LedgerManager
{
    /**
     * Post a new journal entry.
     *
     * @param array $payload
     * @return JournalEntry
     * @throws InvalidArgumentException
     */
    public function post(array $payload): JournalEntry
    {
        // Set default currency if not provided
        $payload['currency'] = $payload['currency'] ?? config('accounting.default_currency', 'USD');

        $this->validatePayload($payload);

        return DB::transaction(function () use ($payload) {
            $entry = JournalEntry::create([
                'reference_type' => $payload['reference_type'] ?? null,
                'reference_id'   => $payload['reference_id'] ?? null,
                'description'    => $payload['description'] ?? null,
                'entry_date'     => $payload['entry_date'] ?? now(),
                'currency'       => $payload['currency'],
                'status'         => 'posted',
            ]);

            foreach ($payload['lines'] as $line) {
                $entry->lines()->create([
                    'account_id' => $line['account_id'],
                    'type'       => $line['type'],
                    'amount'     => $line['amount'],
                    'currency'   => $payload['currency'], // Use entry currency for consistency
                ]);
            }

            return $entry->load('lines');
        });
    }

    /**
     * Validate the journal entry payload.
     *
     * @param array $payload
     * @throws InvalidArgumentException
     */
    private function validatePayload(array $payload): void
    {
        if (empty($payload['currency'])) {
            throw new InvalidArgumentException('Currency is required.');
        }

        if (empty($payload['lines']) || count($payload['lines']) < 2) {
            throw new InvalidArgumentException('A journal entry must have at least 2 lines.');
        }

        $debits = 0;
        $credits = 0;
        $accountIds = collect($payload['lines'])->pluck('account_id')->unique();

        // Verify accounts exist
        $existingAccountsCount = Account::whereIn('id', $accountIds)->count();
        if ($existingAccountsCount !== $accountIds->count()) {
            throw new InvalidArgumentException('One or more account IDs are invalid.');
        }

        foreach ($payload['lines'] as $line) {
            if (!in_array($line['type'], ['debit', 'credit'])) {
                throw new InvalidArgumentException("Invalid line type: {$line['type']}");
            }

            if (!isset($line['amount']) || $line['amount'] <= 0) {
                throw new InvalidArgumentException('Line amount must be greater than 0.');
            }

            if ($line['type'] === 'debit') {
                $debits += $line['amount'];
            } else {
                $credits += $line['amount'];
            }
        }

        // Check for balance using a small epsilon for float comparison safety
        if (abs($debits - $credits) > 0.000001) {
            throw new InvalidArgumentException(
                "Unbalanced entry. Debits: {$debits}, Credits: {$credits}"
            );
        }
    }
}