<?php
namespace Greenmind\Accounting\Models;

use Database\Factories\AccountFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function getTable()
    {
        return config('accounting.tables.accounts', 'accounts');
    }

    protected static function newFactory(): AccountFactory
    {
        return AccountFactory::new();
    }
}