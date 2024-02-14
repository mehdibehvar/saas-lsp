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
 * @property array<string, string> $selectors
 * TODO: Merge with BatchHandler
 */
class SelectOptions
{
    public function __construct(
        private readonly array $selectors,
        private readonly int $perPage,
        private readonly ?string $searchKey = null,
    ) {
    }

    public function getOptions(string $keySeparator = ',', string $valueSeparator = ' '): array
    {
        $data = [];
        foreach ($this->selectors as $tableName => $prefix) {
            $prefix = is_numeric($prefix) ? null : $prefix;
            $selector = EnumSelectors::from($tableName)->getSelector();
            $selector = $selector
                ->setPrefix($prefix)
                ->setKeySeparator($keySeparator)
                ->setValueSeparator($valueSeparator);
            $data = array_merge(
                $data,
                $selector->getPaginateItems($this->perPage, $this->searchKey),
            );
        }

        return $data;
    }
}
