<?php

namespace App\Core\General\Utilities;

class Faker
{
    public static function RialPrice($min = 500000, $max = 15000000): float|int
    {
        $totalPrice = floor(rand($min, $max) / 1000);

        return $totalPrice * 1000;
    }
}
