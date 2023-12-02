<?php

namespace App\Core\BI\Services\Types;

class Filter extends BaseType
{
    public function makeInputSearch(string $name, string $placeholder = 'جستجو کنید ...'): self
    {
        $type = 'input';
        $this->options[] = compact('type', 'name', 'placeholder');

        return $this;
    }

    public function makeSelect(string $name, array $options, string $placeholder = 'انتخاب کنید'): self
    {
        $type = 'select';
        $this->options[] = compact('type', 'name', 'options', 'placeholder');

        return $this;
    }
}