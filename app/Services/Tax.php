<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
