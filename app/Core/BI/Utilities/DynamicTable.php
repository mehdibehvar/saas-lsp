<?php

declare(strict_types=1);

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

namespace App\Core\BI\Utilities;

class DynamicTable
{
    private array $filteredColumns;
    private array $result = [];

    public function __construct(private array $columns, private $data)
    {
    }

    private function filterColumns(): void
    {
        foreach ($this->columns as $column) {
            $this->validateColumn($column);
            $allDisplay = true;

            foreach ($this->data as $row) {
                if (! $column['shouldDisplay']($row, $this->data)) {
                    $allDisplay = false;
                    break;
                }
            }

            if ($allDisplay) {
                $this->filteredColumns[] = $column;
            }
        }
    }

    public function process(): self
    {
        $this->filterColumns();

        foreach ($this->data as $row) {
            $processedRow = [];

            foreach ($this->filteredColumns as $column) {
                $processedRow[$column['key']] = $column['format']($row);
            }

            $this->result[] = $processedRow;
        }

        return $this;
    }

    public function addSumRow(): self
    {
        $sumRow = [];
        foreach ($this->filteredColumns as $column) {
            $sumRow[$column['key']] = $column['calculateSum']($this->data);
        }
        $this->result[] = $sumRow;

        return $this;
    }

    public function getLabels(): array
    {
        return data_get($this->filteredColumns, '*.label');
    }

    public function getBody(): array
    {
        return $this->result;
    }

    public function getColumnData(string $column): array
    {
        return data_get($this->result, "*.$column");
    }

    public function validateColumn(mixed $column): void
    {
        $requiredKeys = ['key', 'label', 'shouldDisplay', 'format'];

        foreach ($requiredKeys as $requiredKey) {
            if (! array_key_exists($requiredKey, $column)) {
                throw new \Exception("Column must include the key: '{$requiredKey}'");
            }
        }
    }
}
