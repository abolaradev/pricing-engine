<?php

namespace Abolaradev\Price;

use Illuminate\Support\ServiceProvider;

class priceServiceProvider extends ServiceProvider
{
     /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge package configuration.
        $this->mergeConfigFrom(
            __DIR__.'/../config/pricing-engine.php',
            'pricing-engine'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publishing is only available when running from the console
        if (! $this->app->runningInConsole()) {
            return;
        }

        // Publish the package configuration file
        $this->publishes([
            __DIR__.'/../config/pricing-engine.php' => config_path('pricing-engine.php'),
        ], ['pricing-engine', 'pricing-engine-config']);
    }
}
