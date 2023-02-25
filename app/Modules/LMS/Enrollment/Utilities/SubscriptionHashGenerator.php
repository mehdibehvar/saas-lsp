<?php

namespace App\Modules\LMS\Enrollment\Utilities;

use App\Modules\LMS\Enrollment\Entities\Subscription;
use Illuminate\Support\Str;

class SubscriptionHashGenerator
{
    public static function generate(int $length = 16)
    {
        $generatedRandomStr = Str::random($length);
        if (Subscription::where('hash', $generatedRandomStr)->count()) {
            self::generate($length);
        }

        return $generatedRandomStr;
    }
}
