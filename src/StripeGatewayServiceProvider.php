<?php

namespace Farzana\StripeGateway;

use Illuminate\Support\ServiceProvider;

class StripeGatewayServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/stripe.php' => config_path('stripe.php'),
        ], 'stripe-config');
    }
}
