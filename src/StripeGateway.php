<?php

namespace Farzana\StripeGateway;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Customer;
use Stripe\Refund;
class StripeGateway
{
   public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    public function testConnection()
    {
        return "Stripe Gateway Loaded Successfullyn again! ";
    }
// first show 
    // public function createPaymentIntent($amount = 100, $currency = 'usd')
    // {
    //     try {
    //         $intent = PaymentIntent::create([
    //             'amount' => $amount,
    //             'currency' => $currency,
    //         ]);

    //         return $intent;
    //     } catch (\Exception $e) {
    //         return $e->getMessage();
    //     }
    // }
 // last edit
       public function createPaymentIntent($amount, $currency = 'usd', $metadata = [])
    {
        return PaymentIntent::create([
            'amount' => $amount,
            'currency' => $currency,
            'automatic_payment_methods' => ['enabled' => true],
            'metadata' => $metadata
        ]);
    }

    // Customer Create
public function createCustomer($email, $name = null)
{
    return Customer::create([
        'email' => $email,
        'name' => $name
    ]);
}

public function refund($paymentIntentId, $amount = null)
{
    return Refund::create([
        'payment_intent' => $paymentIntentId,
        'amount' => $amount, // null হলে full refund
    ]);
}


    public function test()
    {
        return "Stripe Gateway Loaded Successfully!";
    }
}
