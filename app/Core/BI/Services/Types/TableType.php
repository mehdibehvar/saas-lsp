<?php

namespace App\Core\BI\Services\Types;

class TableType extends BaseType
{
    public function __construct()
    {
        $this->options = [
            'head' => [],
            'body' => [],
        ];
    }

    public function setHead(array $columns): self
    {
        $this->setOption([
            'head' => $columns
        ]);

        return $this;
    }

    public function setBody(array $rows): self
    {
        $this->setOption([
            'body' => $rows
        ]);

        return $this;
    }
}