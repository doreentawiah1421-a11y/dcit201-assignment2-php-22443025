<?php

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/D', $phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value}, {$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return 'Card ending in ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %s | Method: %s | Fee: GHS %s | Total: GHS %s',
        number_format($amount, 2),
        $method->getName(),
        number_format($fee, 2),
        number_format($total, 2)
    );
}
