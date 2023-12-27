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
                'en' => Str::snake($case->name),
                'fa' => $case->toPersian(),
                'id' => $case->value,
            ];
        }

        return $casesWithName;
    }
}
