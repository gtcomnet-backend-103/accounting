<?php

use Greenmind\Accounting\Facades\Ledger;
use Greenmind\Accounting\Models\Account;
use Greenmind\Accounting\Models\JournalEntry;

it('creates a balanced journal entry', function () {

    $cash = Account::create([
        'name' => 'Cash',
        'currency' => 'USD',
    ]);

    $revenue = Account::create([
        'name' => 'Revenue',
        'currency' => 'USD',
    ]);

    $entry = Ledger::entry('Payment received')
        ->currency('USD')
        ->debit($cash->id, 10000)
        ->credit($revenue->id, 10000)
        ->post();

    expect($entry)->toBeInstanceOf(JournalEntry::class);

    $this->assertDatabaseHas('journal_entries', [
        'id' => $entry->id,
        'currency' => 'USD',
    ]);

    $this->assertDatabaseCount('journal_lines', 2);
});