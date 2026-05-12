<?php
namespace Greenmind\Accounting;

use Illuminate\Support\ServiceProvider;
use Greenmind\Accounting\Services\LedgerEntryBuilder;
use Greenmind\Accounting\Services\LedgerManager;

class AccountingServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/accounting.php', 'accounting'
        );

        $this->app->singleton('ledger', function ($app) {
            return new LedgerManager();
        });

        $this->app->singleton(LedgerEntryBuilder::class, function ($app) {
            return new LedgerEntryBuilder(
                $app->make(LedgerManager::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Load migrations automatically
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            // Publishing config
            $this->publishes([
                __DIR__.'/../config/accounting.php' => config_path('accounting.php'),
            ], 'accounting-config');

            // Publishing migrations
            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'accounting-migrations');
        }
    }
}