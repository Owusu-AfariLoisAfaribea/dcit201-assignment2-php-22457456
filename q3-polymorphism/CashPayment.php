<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 3: Polymorphism

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
