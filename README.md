# Birpay Laravel Package

Laravel integration package for the [Birpay](https://birpay.az) payment gateway.

## Installation

```bash
composer require your-vendor/birpay-laravel
```

Publish the config file:

```bash
php artisan vendor:publish --tag=birpay-config
```

## Configuration

Add these variables to your `.env` file:

```env
BIRPAY_MERCHANT_ID=your-merchant-id
BIRPAY_TERMINAL_ID=your-terminal-id
BIRPAY_CLIENT_ID=your-client-id
BIRPAY_CLIENT_SECRET=your-client-secret
BIRPAY_RETURN_URL=https://your-app.com/payment/callback
```

## Usage

### Create a payment

```php
use YourVendor\Birpay\Birpay;

$paymentData = Birpay::createPayment($order, $price, $installmentMonths);
$confirmUrl  = $paymentData['confirmation']['confirmUrl'] ?? null;

return redirect($confirmUrl);
```

### Get payment details

```php
$data = Birpay::getPayment($sessionId);
```

### Refund a payment

```php
$result = Birpay::refundPayment($sessionId, $amount);
```

## Routes

The package registers these routes automatically:

| Method | URL | Name |
|--------|-----|------|
| ANY | `/payment/callback` | `payment.callback` |
| GET | `/payment/{sessionId}` | `payment.show` |
| POST | `/payment/{sessionId}/refund` | `payment.refund` |

The `/payment/callback` route is automatically excluded from CSRF verification.
