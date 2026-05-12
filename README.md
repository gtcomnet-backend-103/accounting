# Laravel Accounting

A simple, robust double-entry accounting package for Laravel.

## Installation

You can install the package via composer:

```bash
composer require greenmind/accounting
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="accounting-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="accounting-config"
```

## Usage

### Creating Accounts

```php
use Greenmind\Accounting\Models\Account;

$cash = Account::create(['name' => 'Cash', 'currency' => 'USD']);
$revenue = Account::create(['name' => 'Sales Revenue', 'currency' => 'USD']);
```

### Posting Journal Entries

You can use the `Ledger` facade to create balanced journal entries:

```php
use Greenmind\Accounting\Facades\Ledger;

$entry = Ledger::entry('Payment for Order #123')
    ->currency('USD')
    ->debit($cash->id, 100.00)
    ->credit($revenue->id, 100.00)
    ->post();
```

The `post()` method will automatically validate that the entry is balanced (debits = credits) and that all accounts exist.

## Testing

```bash
composer test
```

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
# accounting
