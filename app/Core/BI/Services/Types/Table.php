<?php

namespace App\Core\BI\Services\Types;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Pagination\Paginator;
use App\Core\BI\Services\Enums\TableActionEnum;

class Table extends BaseType
{
    public function setHead(array $columns): self
    {
        $this->validateHead($columns);
        $this->setOption(['head' => $columns]);
        return $this;
    }

    public function setBody(array $rows): self
    {
        $this->validateBody($rows);
        $this->setOption(['body' => $rows]);
        return $this;
    }

    public function paginate(LengthAwarePaginator|Paginator $collection, string $url): self
    {
        $currentPage = $collection->currentPage();

        $this->nextPage($collection->hasMorePages() ? $url . '?page=' . ($currentPage + 1) : null);
        $this->pervPage($currentPage > 1 ? $url . '?page=' . ($currentPage - 1) : null);
        return $this;
    }

    public function nextPage(?string $url = null): self
    {
        $this->options['next_page'] = $url;
        return $this;
    }

    public function pervPage(?string $url = null): self
    {
        $this->options['perv_page'] = $url;
        return $this;
    }

    private function validateHead(array $columns): void
    {
        if (empty($columns) || !array_is_list($columns) || array_filter($columns, 'is_string') !== $columns) {
            throw new \InvalidArgumentException('Head must be a non-empty list of strings.');
        }
    }

    private function validateBody(array $rows): void
    {
        foreach ($rows as $rowIndex => $row) {
            if (!is_array($row)) {
                throw new \InvalidArgumentException("Row at index $rowIndex must be a list of column data.");
            }
            foreach ($row as $colIndex => $cell) {
                if (is_array($cell) && isset($cell['type'])) {
                    $action = TableActionEnum::from($cell['type']);
                    $action->validateColumnData($cell);
                }
            }
        }
    }
}