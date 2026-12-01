<?php

namespace App\Providers;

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
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $settings = \App\Models\Setting::all();
                foreach ($settings as $setting) {
                    config(['settings.' . $setting->key => $setting->value]);
                }
            }
        } catch (\Throwable $e) {
            // Graceful fallback if database is not yet ready or migrating
        }
    }
}
