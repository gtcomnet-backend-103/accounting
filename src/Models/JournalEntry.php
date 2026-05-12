<?php
namespace Greenmind\Accounting\Models;

use Database\Factories\JournalEntryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JournalEntry extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function getTable()
    {
        return config('accounting.tables.journal_entries', 'journal_entries');
    }

    protected static function newFactory(): JournalEntryFactory
    {
        return JournalEntryFactory::new();
    }

    public function lines(): HasMany
    {
        return $this->hasMany(JournalLine::class);
    }
}