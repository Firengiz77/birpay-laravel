<?php

namespace Firengiz77\Birpay;

use Illuminate\Support\ServiceProvider;

class BirpayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/birpay.php', 'birpay');
    }

    public function boot(): void
    {
        // Config publish
        $this->publishes([
            __DIR__ . '/../config/birpay.php' => config_path('birpay.php'),
        ], 'birpay-config');

        // Routes
        $this->loadRoutesFrom(__DIR__ . '/routes/web.php');
    }
}
