<?php

namespace App\Core\General\Contracts;

use Illuminate\Support\Str;

trait EnumCasesWithName
{
    public static function casesWithName(array $cases = []): array
    {
        $casesWithName = [];
        $cases = empty($cases) ? self::cases() : $cases;

        foreach ($cases as $case) {
            $casesWithName[$case->value] = [
                'id' => $case->value,
                'name_en' => Str::snake($case->name),
                'name_fa' => $case->toPersian(),
                'order' => $case->value,
            ];
        }

        return $casesWithName;
    }
}
