<?php

namespace App\Core\BI\Services\Types;

use Illuminate\Contracts\Support\Arrayable;

class SelectFilter implements Arrayable
{
    public function __construct(
        public string $name,
        public array $options = [],
        public ?string $url = null,
        public string $placeholder = 'انتخاب کنید',
        public ?string $valueKey = null,
        public ?string $textKey = null,
        public ?string $pathKey = null,
        public ?string $totalKey = null,
    ) {
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}