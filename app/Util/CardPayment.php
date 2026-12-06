<?php

namespace App\Util;

use App\Interfaces\PaymentMethodInterface;

class CardPayment implements PaymentMethodInterface
{
    public function getInitialStatus(): string
    {
        return 'paid';
    }

    public function getName(): string
    {
        return 'card';
    }
}
