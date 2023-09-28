<?php

namespace App\Modules\Gamification\Providers;

use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Badge\Policies\BadgePolicy;
use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Policies\GiftPolicy;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Policies\UnitPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class GamificationPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Badge::class => BadgePolicy::class,
        Gift::class => GiftPolicy::class,
        Unit::class => UnitPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
