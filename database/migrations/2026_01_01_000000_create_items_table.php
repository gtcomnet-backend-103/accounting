<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = config('accounting.tables');

        Schema::create($tables['accounts'] ?? 'accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('currency', 3);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create($tables['journal_entries'] ?? 'journal_entries', function (Blueprint $table) {
            $table->id();

            $table->string('reference_type')->nullable();
            $table->string('reference_id')->nullable();

            $table->string('description')->nullable();

            $table->dateTime('entry_date');

            $table->string('currency', 3);

            $table->string('status')->default('posted');

            $table->timestamps();
        });

        Schema::create($tables['journal_lines'] ?? 'journal_lines', function (Blueprint $table) use ($tables) {
            $table->id();

            $table->foreignId('journal_entry_id')
                ->constrained($tables['journal_entries'] ?? 'journal_entries')
                ->cascadeOnDelete();

            $table->foreignId('account_id')
                ->constrained($tables['accounts'] ?? 'accounts');

            $table->enum('type', ['debit', 'credit']);

            $table->decimal('amount', 18, 2);

            $table->string('currency', 3);

            $table->timestamps();

            $table->index(['account_id']);
            $table->index(['journal_entry_id']);
        });
    }

    public function down(): void
    {
        $tables = config('accounting.tables');

        Schema::dropIfExists($tables['journal_lines'] ?? 'journal_lines');
        Schema::dropIfExists($tables['journal_entries'] ?? 'journal_entries');
        Schema::dropIfExists($tables['accounts'] ?? 'accounts');
    }
};