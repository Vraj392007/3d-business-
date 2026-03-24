<?php

namespace App\Providers;

use Filament\Panel;
use Illuminate\Support\ServiceProvider;

class FilamentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register default Filament panel
        Panel::make()
            ->id('admin')       // unique id for the panel
            ->default()         // 🔹 makes this the default panel
            ->path('admin')     // URL path for admin panel
            ->register();
    }
}