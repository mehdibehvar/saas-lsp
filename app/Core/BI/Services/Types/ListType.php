<?php

namespace App\Core\BI\Services\Types;

class ListType extends BaseType
{
    public function __construct()
    {
        $this->options = [];
    }

    public function makeRow(array ...$columns)
    {
        $this->options[] = $columns;
        return $this;
    }

    public function makeImageColumn(string $src, string $alt): array
    {
        $type = 'image';
        return compact('type', 'src', 'alt');
    }

    public function makeTextColumn(string $text): array
    {
        $type = 'text';
        return compact('type', 'text');
    }

    public function makeTitleSubtitleColumn(string $title, string $subtitle): array
    {
        $type = 'title-subtitle';
        return compact('type', 'title', 'subtitle');
    }

    public function makeIconColumn(string $icon): array
    {
        $type = 'icon';
        return compact('type', 'icon');
    }
}