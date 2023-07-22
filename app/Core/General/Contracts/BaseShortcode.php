<?php

namespace App\Core\General\Contracts;

abstract class BaseShortcode
{
    public function __construct(protected array $data)
    {
    }

    abstract public function toHml();

    public function parseContent()
    {
        return $this->data[5];
    }

    public function attributes(): array
    {
        $map = [
            'w' => 'width',
            'h' => 'height',
        ];
        $attributes = explode(' ', trim($this->data[3]));

        $attrs = [];
        foreach ($attributes as $attribute) {
            $data = explode('=', $attribute);
            $attrs[$map[$data[0]] ?? $data[0]] = isset($data[1]) ?? '';
        }

        return $attrs;
    }
}
