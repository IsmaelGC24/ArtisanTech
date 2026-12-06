<?php

namespace App\Providers;

use App\Interfaces\PaymentMethodInterface;
use App\Util\CardPayment;
use App\Util\CashOnDeliveryPayment;
use Illuminate\Support\ServiceProvider;

class PaymentMethodProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentMethodInterface::class, function (): PaymentMethodInterface {
            if (request()->get('payment_method') === 'cash') {
                return new CashOnDeliveryPayment;
            } else {
                return new CardPayment;
            }
        });
    }
}
