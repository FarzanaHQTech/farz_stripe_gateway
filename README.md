
# farz_stripe_gateway

A simple and clean Stripe Payment Gateway package for Laravel applications.  
This package provides an easy API for creating Payment Intents, Customers, Refunds,  
and includes automatic service provider registration.

---

##  Features

- Create Stripe Payment Intents
- Create Stripe Customers
- Process Refunds
- Metadata support (Order ID, User ID, etc.)
- Auto Service Provider Discovery
- Clean, simple API for developers
- Fully extensible for future payment types

---

your project in composer.json file e 
Add GitHub repository to your project's `composer.json`

```json
"repositories": [
  {
    "type": "vcs",
    "url": "https://github.com/FarzanaHQTech/farz_stripe_gateway"
  }
],
"minimum-stability": "dev",
"prefer-stable": true

## 📦 Installation

Install via composer:

```bash
composer require farzana/stripe-gateway:dev-main

# Add your Stripe keys in your Laravel .env file:
STRIPE_SECRET=sk_test_xxxxxxxxxxxxx
STRIPE_PUBLIC=pk_test_xxxxxxxxxxxxx
# 🧩 Usage
# Create Payment Intent controller
use FarzanaHQTech\FarzStripeGateway\StripeGateway;

$stripe = new StripeGateway();

$payment = $stripe->createPaymentIntent(500, 'usd', [
    'order_id' => 'ORD-1001'
]);

return $payment;
$stripe = new StripeGateway();

return $stripe->refund("pi_xxxxxxxxxxxxx");
Testing Routes (optional)

# You can add these to your Laravel project's web.php only for testing:
# Route::get('/stripe-test', function () {
#     $stripe = new StripeGateway();
#     return $stripe->testConnection();
# });

# Route::get('/stripe-pay', function () {
#     $stripe = new StripeGateway();
#     return $stripe->createPaymentIntent(500, 'usd', [
#         'order_id' => 'ORD-1001'
#     ]);
# });

# Route::get('/stripe-customer', function () {
#     $stripe = new StripeGateway();
#     return $stripe->createCustomer("test@example.com", "Farzana");
# });

# Route::get('/stripe/refund/{id}', function ($id) {
#     $stripe = new StripeGateway();
#     return $stripe->refund($id);
# });



