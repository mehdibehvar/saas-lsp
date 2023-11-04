<?php

namespace App\Modules\Marketing\Providers;

use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\Marketing\Campaign\Policies\CampaignPolicy;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Marketing\PageEditor\Policies\PageMetaPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class PoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        PageMeta::class => PageMetaPolicy::class,
        Campaign::class => CampaignPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
