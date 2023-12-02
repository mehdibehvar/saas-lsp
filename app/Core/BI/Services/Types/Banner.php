<?php

namespace App\Core\BI\Services\Types;

class Banner extends BaseType
{
    public function setDataset(string $src, string $href, string $alt): self
    {
        $this->options[] = compact('src', 'href', 'alt');

        return $this;
    }
}