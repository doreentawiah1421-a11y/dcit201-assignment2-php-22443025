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

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        $summary = sprintf(
            '%s (%s) - GHS %s',
            $this->name,
            $this->getSku(),
            number_format($this->price, 2)
        );
        $details = $this->getSummaryDetails();

        return $details === '' ? $summary : "$summary - $details";
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * ($percent / 100);
    }

    protected function getSummaryDetails(): string
    {
        return '';
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must use the Y-m-d format.');
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    protected function getSummaryDetails(): string
    {
        return "Expires: {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    protected function getSummaryDetails(): string
    {
        return "Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        protected int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    protected function getSummaryDetails(): string
    {
        return parent::getSummaryDetails() . " - Storage: {$this->storageGB} GB";
    }
}
