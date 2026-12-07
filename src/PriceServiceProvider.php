<?php

namespace Abolaradev\Price;

use Abolaradev\Price\Services\CurrencyManager;
use Illuminate\Support\ServiceProvider;

class PriceServiceProvider extends ServiceProvider
{
     /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register custom currencies here ...
        CurrencyManager::register(
            currencyCode: 'USDT',
            currencyName: 'Tether'
        );

        CurrencyManager::register(
            currencyCode: 'تومان',
            currencyName: 'Iranian Tooman',
        );

         // Merge package configuration.
        $this->mergeConfigFrom(
            __DIR__.'/../config/price.php',
            'price'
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

        // Publish the service provider file
        $this->publishes([
            __DIR__.'/../src/PriceServiceProvider.php' => app_path('Providers/PriceServiceProvider.php'),
        ], ['price','price-provider']);

        // Publish the package configuration file
        $this->publishes([
            __DIR__.'/../config/price.php' => config_path('price.php'),
        ], ['price', 'price-config']);
    }
}
