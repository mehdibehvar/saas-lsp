<?php

namespace App\Core\General\Contracts;

abstract class BaseShortcode
{
    public function __construct(protected array $data)
    {
    }

    abstract public function toHml();

    public function parseContent(): array
    {
        $content = $this->data[5];

        return array_filter(explode('\n', $content));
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
            $attrs[$map[$data[0]] ?? $data[0]] = $data[1];
        }

        return $attrs;
    }
}
