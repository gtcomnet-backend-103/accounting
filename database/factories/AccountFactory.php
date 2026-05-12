<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Greenmind\Accounting\Models\Account;

class AccountFactory extends Factory
{
    protected $model = Account::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' Account',
            'currency' => 'USD',
            'is_active' => true,
        ];
    }
}