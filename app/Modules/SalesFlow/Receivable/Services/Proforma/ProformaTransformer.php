<?php

namespace App\Modules\SalesFlow\Receivable\Services\Proforma;

class ProformaTransformer
{
    public function __construct(
        private readonly array $data
    ) {
    }

    public static function empty(): ProformaTransformer
    {
        return new self([]);
    }

    public function toArray(): array
    {
        return $this->data;
    }

    public function isEmpty(): bool
    {
        return empty($this->data);
    }
}
