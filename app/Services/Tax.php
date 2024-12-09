<?php

namespace App\Services;

class Tax
{
    public function getTaxRate(): float
    {
        return (float) setting('tax_percentage', 9);
    }

    public function getVat(): float
    {
        return $this->getTaxRate() / 100;
    }

    public function getAmountVat(float $amount): float
    {
        $vat = $this->getVat();

        return round(($amount / (1 + $vat)) * $vat);
    }
}
