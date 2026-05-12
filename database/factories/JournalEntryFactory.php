<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Greenmind\Accounting\Models\JournalEntry;

class JournalEntryFactory extends Factory
{
    protected $model = JournalEntry::class;

    public function definition(): array
    {
        return [
            'entry_date' => now(),
            'currency' => 'USD',
            'status' => 'posted',
            'description' => $this->faker->sentence(),
        ];
    }
}
