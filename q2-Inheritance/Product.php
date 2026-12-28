//Pius Fiebor -22492681 Question 2
<?php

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

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    final public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * $percent / 100;
    }
}
