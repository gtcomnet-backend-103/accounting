<?php
namespace Greenmind\Accounting\Models;

use Database\Factories\JournalLineFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalLine extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function getTable()
    {
        return config('accounting.tables.journal_lines', 'journal_lines');
    }

    protected static function newFactory(): JournalLineFactory
    {
        return JournalLineFactory::new();
    }
}