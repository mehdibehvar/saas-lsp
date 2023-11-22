<?php

namespace App\Core\General\Contracts;

use Illuminate\Support\Str;

trait EnumCasesWithName
{
    public static function casesWithName(): array
    {
        $casesWithName = [];
        foreach (self::cases() as $case){
            $casesWithName[Str::snake($case->name)] = $case->value;
        }

        return $casesWithName;
    }
}
