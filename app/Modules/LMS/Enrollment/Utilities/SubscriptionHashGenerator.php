<?php

namespace App\Modules\LMS\Enrollment\Utilities;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Support\Str;

class SubscriptionHashGenerator
{
    public static function generate(int $length = 16)
    {
        $generatedRandomStr = Str::random($length);
        if (Enrollment::where('hash', $generatedRandomStr)->count()) {
            self::generate($length);
        }

        return $generatedRandomStr;
    }
}
