<?php

namespace App\Modules\Marketing\Providers;

use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Marketing\PageEditor\Policies\PageMetaPolicies;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class PoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        PageMeta::class => PageMetaPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
