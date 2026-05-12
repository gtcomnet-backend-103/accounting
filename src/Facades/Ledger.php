<?php

namespace Greenmind\Accounting\Facades;

use Illuminate\Support\Facades\Facade;
use Greenmind\Accounting\Services\LedgerEntryBuilder;
use Greenmind\Accounting\Models\JournalEntry;

/**
 * @method static LedgerEntryBuilder entry(string $description = null)
 * @method static JournalEntry post(array $payload)
 *
 * @see \Greenmind\Accounting\Services\LedgerManager
 */
class Ledger extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'ledger';
    }

    public static function entry(string $description = null): LedgerEntryBuilder
    {
        $builder = app(LedgerEntryBuilder::class);

        if ($description) {
            $builder->description($description);
        }

        return $builder;
    }
}