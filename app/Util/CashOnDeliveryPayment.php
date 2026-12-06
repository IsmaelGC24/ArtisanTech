<?php

namespace App\Util;

use App\Interfaces\PaymentMethodInterface;

class CashOnDeliveryPayment implements PaymentMethodInterface
{
    public function getInitialStatus(): string
    {
        return 'pending';
    }

    public function getName(): string
    {
        return 'cash';
    }
}
