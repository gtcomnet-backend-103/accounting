<?php

use Greenmind\Accounting\Facades\Ledger;
use Greenmind\Accounting\Models\Account;
use Greenmind\Accounting\Models\JournalEntry;

beforeEach(function () {
    $this->cash = Account::factory()->create(['name' => 'Cash', 'currency' => 'USD']);
    $this->revenue = Account::factory()->create(['name' => 'Revenue', 'currency' => 'USD']);
});

it('throws exception for unbalanced entries', function () {
    expect(fn () => Ledger::entry('Unbalanced')
        ->currency('USD')
        ->debit($this->cash->id, 100)
        ->credit($this->revenue->id, 50)
        ->post()
    )->toThrow(InvalidArgumentException::class, 'Unbalanced entry');
});

it('throws exception for invalid account IDs', function () {
    expect(fn () => Ledger::entry('Invalid Account')
        ->currency('USD')
        ->debit(999, 100)
        ->credit($this->revenue->id, 100)
        ->post()
    )->toThrow(InvalidArgumentException::class, 'One or more account IDs are invalid');
});

it('throws exception for less than 2 lines', function () {
    expect(fn () => Ledger::entry('Single Line')
        ->currency('USD')
        ->debit($this->cash->id, 100)
        ->post()
    )->toThrow(InvalidArgumentException::class, 'at least 2 lines');
});

it('uses default currency from config if none provided', function () {
    // USD is the default in config
    $entry = Ledger::entry('Default Currency')
        ->debit($this->cash->id, 100)
        ->credit($this->revenue->id, 100)
        ->post();

    expect($entry->currency)->toBe('USD');
});

it('throws exception for invalid line amount', function () {
    expect(fn () => Ledger::entry('Zero Amount')
        ->currency('USD')
        ->debit($this->cash->id, 0)
        ->credit($this->revenue->id, 0)
        ->post()
    )->toThrow(InvalidArgumentException::class, 'amount must be greater than 0');
});

it('successfully creates a journal entry with factories', function () {
    $entry = Ledger::entry('Valid Entry')
        ->currency('USD')
        ->debit($this->cash, 500)
        ->credit($this->revenue, 500)
        ->post();

    expect($entry)->toBeInstanceOf(JournalEntry::class)
        ->and($entry->lines)->toHaveCount(2);

    $this->assertDatabaseHas('journal_entries', ['description' => 'Valid Entry']);
});
