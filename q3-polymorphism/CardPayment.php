<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 3: Polymorphism

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
        if (!preg_match('/^[0-9]{16}$/', $cardNumber)) {
            throw new InvalidArgumentException("Card number must contain exactly 16 digits.");
        }
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
