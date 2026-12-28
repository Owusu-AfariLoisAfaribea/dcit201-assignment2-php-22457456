<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "Product: {$this->name}, Price: GHS {$this->price}, SKU: {$this->sku}";
    }

    public function applyDiscount(float $percentage): float
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException("Invalid discount percentage.");
        }

        $this->price -= $this->price * ($percentage / 100);

        return $this->price;
    }
}
