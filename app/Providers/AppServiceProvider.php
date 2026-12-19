<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('*', function (\Illuminate\View\View $view): void {
            $view->with('availabilityYear', $this->availabilityYear());
        });
    }

    /**
     * The year to advertise availability for: next year once December starts.
     */
    private function availabilityYear(): int
    {
        return now()->addMonth()->year;
    }
}
