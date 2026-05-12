<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Greenmind\Accounting\Models\Account;
use Greenmind\Accounting\Models\JournalEntry;
use Greenmind\Accounting\Models\JournalLine;

class JournalLineFactory extends Factory
{
    protected $model = JournalLine::class;

    public function definition(): array
    {
        return [
            'journal_entry_id' => JournalEntry::factory(),
            'account_id' => Account::factory(),
            'type' => $this->faker->randomElement(['debit', 'credit']),
            'amount' => $this->faker->randomFloat(2, 10, 1000),
            'currency' => 'USD',
        ];
    }
}
