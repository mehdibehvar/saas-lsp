<?php

namespace App\Core\BI\Services\Types;

class BannerType extends BaseType
{
    private array $datasets = [];

    public function __construct()
    {
        $this->options = [];
    }

    public function setDataset(string $image, string $link, string $alt): self
    {
        $dataset = compact('image', 'link', 'alt');

        $this->datasets[] = $dataset;

        $this->setOption($this->datasets);

        return $this;
    }
}