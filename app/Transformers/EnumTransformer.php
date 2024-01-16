<?php

namespace App\Transformers;

use League\Fractal\Resource\Collection;

class EnumTransformer extends BaseTransformer
{
    public $name;
    public $value;

    public function transform($enum): array|Collection
    {
        $data = [
            'name' => $enum->name,
            'value' => $enum->value,
            'cases' => $this->casesWithName($enum),
        ];
        $methods = collect(get_class_methods($enum))->filter(fn ($method) => str($method)->startsWith('to'));
        if ($methods->isNotEmpty()) {
            foreach ($methods as $method) {
                $data[str($method)->snake()->value()] = $enum->{$method}();
            }
        }
        return $data;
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
