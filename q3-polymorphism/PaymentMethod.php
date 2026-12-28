<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
