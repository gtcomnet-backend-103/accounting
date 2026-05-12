<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Table Names
    |--------------------------------------------------------------------------
    |
    | The table names used by the accounting system.
    |
    */
    'tables' => [
        'accounts' => 'accounts',
        'journal_entries' => 'journal_entries',
        'journal_lines' => 'journal_lines',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Currency
    |--------------------------------------------------------------------------
    |
    | This is the default currency that will be used for accounts and journal
    | entries if none is specified.
    |
    */
    'default_currency' => env('ACCOUNTING_DEFAULT_CURRENCY', 'USD'),
];
