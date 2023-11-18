<?php

namespace App\Core\BI\Services\Types;

class ModalType extends BaseType
{
    private array $items = [];

    public function setHeaderTitle(string $title): self
    {
        $this->setOption([
            'header_title' => $title
        ]);

        return $this;
    }

    public function setItem(string $type, string $key, string $value): self
    {
        $item = compact('type', 'key', 'value');

        $this->items[] = $item;

        $this->setOption([
            'items' => $this->items
        ]);

        return $this;
    }
}