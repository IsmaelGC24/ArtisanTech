<?php

namespace App\Interfaces;

interface PaymentMethodInterface
{
    public function getInitialStatus(): string;

    public function getName(): string;
}
