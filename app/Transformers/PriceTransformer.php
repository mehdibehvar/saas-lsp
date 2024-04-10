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

namespace App\Transformers;

use App\Core\General\Utilities\PriceFormatter;
use League\Fractal\Resource\Collection;

class PriceTransformer extends BaseTransformer
{
    public float $main;

    public string $human;

    public string $summaryHuman;

    public string $readable;

    public string $currency;

    public function transform($price): array|Collection
    {
        $price              = (float) $price;
        $this->main         = $price;
        $this->human        = $price > 0 ? PriceFormatter::normal($price) : 'رایگان';
        $this->summaryHuman = $price > 0 ? PriceFormatter::summary($price) : 'رایگان';
        $this->readable     = number_format($price);
        $this->currency     = 'تومان';

        return [
            'main'          => $this->main,
            'human'         => $this->human,
            'human_summary' => $this->summaryHuman,
            'readable'      => $this->readable,
            'currency'      => $this->currency,
        ];
    }
}
