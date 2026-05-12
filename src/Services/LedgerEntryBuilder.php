<?php

namespace Greenmind\Accounting\Services;

use Greenmind\Accounting\Models\JournalEntry;

class LedgerEntryBuilder
{
    protected ?string $description = null;
    protected ?string $currency = null;
    protected array $lines = [];
    protected LedgerManager $manager;

    public function __construct(LedgerManager $manager)
    {
        $this->manager = $manager;
    }

    public function description(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function currency(string $currency): self
    {
        $this->currency = $currency;
        return $this;
    }

    public function debit($account, float $amount): self
    {
        $this->lines[] = [
            'account_id' => $this->resolveAccountId($account),
            'type' => 'debit',
            'amount' => $amount,
        ];

        return $this;
    }

    public function credit($account, float $amount): self
    {
        $this->lines[] = [
            'account_id' => $this->resolveAccountId($account),
            'type' => 'credit',
            'amount' => $amount,
        ];

        return $this;
    }

    /**
     * Post the journal entry.
     *
     * @return JournalEntry
     */
    public function post(): JournalEntry
    {
        return $this->manager->post([
            'description' => $this->description,
            'currency' => $this->currency,
            'lines' => $this->lines,
        ]);
    }

    /**
     * Resolve account ID from various formats.
     *
     * @param mixed $account
     * @return int|null
     */
    protected function resolveAccountId($account): ?int
    {
        if (is_int($account)) {
            return $account;
        }

        if (is_object($account) && isset($account->id)) {
            return $account->id;
        }

        // Support for resolving by code has been removed as per requirements.
        return null;
    }
}