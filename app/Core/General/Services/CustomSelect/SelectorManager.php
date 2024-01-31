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

namespace App\Core\General\Services\CustomSelect;

use http\Exception\InvalidArgumentException;

/**
 * @property array<string, EnumSelectors> $selectors
 */
class SelectorManager
{
    public function __construct(
        private readonly array $selectors,
        private readonly int $perPage,
        private readonly ?string $searchKey = null,
    ) {
    }

    public function getSelectors(string $keySeparator = ',', string $valueSeparator = ' '): array
    {
        $data = [];
        foreach ($this->selectors as $prefix => $selector) {
            if (!$selector instanceof EnumSelectors) {
                throw new InvalidArgumentException("Param {$selector} is not valid!");
            }
            $prefix   = is_numeric($prefix) ? null : $prefix;
            $selector = $selector->getSelector($prefix, $keySeparator, $valueSeparator);
            $data     = array_merge(
                $data,
                $selector->getItems($this->perPage, $this->searchKey),
            );
        }

        return $data;
    }
}
