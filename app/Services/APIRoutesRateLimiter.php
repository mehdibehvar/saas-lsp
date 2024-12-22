<?php

namespace App\Services;

use App\Modules\HR\Shared\Utilities\EmployeePositionUtility;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class APIRoutesRateLimiter
{
    public function configure(): void
    {
        RateLimiter::for('api', function (Request $request) {
            if (! $request->user()) {
                Limit::perMinute(config('ratelimits.per_user_ip'))
                    ->by($request->ip());

                return;
            }

            $limit = EmployeePositionUtility::isCurrentUserAnSimpleUser()
                ? config('ratelimits.per_register_user')
                : (3 * config('ratelimits.per_register_user'));

            Limit::perMinute($limit)
                ->by($request->user()->id)
            ;
        });
    }
}
