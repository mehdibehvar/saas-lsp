<?php

namespace App\Transformers;

use League\Fractal\Resource\Collection;

class EnumTransformer extends BaseTransformer
{
    public $name;
    public $value;

    public function transform($enum): array|Collection
    {
        return [
            'name' => $enum->name,
            'value' => $enum->value,
            'to_persian' => method_exists($enum, 'toPersian') ? $enum->toPersian() : null,
            'cases' => $this->casesWithName($enum),
        ];
    }

    public function casesWithName($enum): array
    {
        $casesWithName = [];
        foreach ($enum::cases() as $case) {
            $casesWithName[$case->name] = $case->value;
        }

        return $casesWithName;
    }
}
