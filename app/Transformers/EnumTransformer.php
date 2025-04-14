<?php

namespace App\Transformers;

use BackedEnum;
use League\Fractal\Resource\Collection;

class EnumTransformer extends BaseTransformer
{
    public function transform($enum): null|array|Collection
    {
        return [
            'name'   => $enum->name,
            'value'  => $enum->value,
            'cases'  => $this->getCasesWithValues($enum::class),
            ...$this->transformExtraMethods($enum),
        ];
    }

    public function transformEnum(string $enumClass): array
    {
        $data = [];

        foreach ($enumClass::cases() as $case) {
            $data[$case->name] = [
                'name'  => $case->name,
                'value' => $case->value,
                ...$this->transformExtraMethods($case),
            ];
        }

        return $data;
    }

    private function getCasesWithValues(string $enumClass): array
    {
        return collect($enumClass::cases())
            ->mapWithKeys(fn (BackedEnum $case) => [$case->name => $case->value])
            ->toArray();
    }

    private function transformExtraMethods($enum): array
    {
        return collect(get_class_methods($enum))
            ->filter(fn ($method) => str($method)->startsWith('to'))
            ->mapWithKeys(fn ($method) => [
                str($method)->snake()->value() => $enum->{$method}(),
            ])
            ->toArray();
    }
}
