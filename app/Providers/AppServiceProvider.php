<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\PayrollRecord;
use App\Observers\PayrollRecordObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        PayrollRecord::observe(PayrollRecordObserver::class);
    }
}
