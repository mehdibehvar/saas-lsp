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

/**
 * @property array<string, array<int>> $defaults
 */
class DefaultOptions
{
    public function __construct(
        private readonly array $defaults,
    ) {
    }

    public function getOptions(string $keySeparator = ',', string $valueSeparator = ''): array
    {
        $data = [];
        foreach ($this->defaults as $tableName => $defaults) {
            $selector = EnumSelectors::from($tableName)->getSelector();
            $selector
                ->setPrefix('')
                ->setValueSeparator($valueSeparator)
                ->setKeySeparator($keySeparator);
            $data = $data + $selector->getDefaultItems($defaults);
        }

        return $data;
    }
}
