<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Entities\AccountingCodingNode;
use App\Modules\Accounting\Policies\AccountingRecordPolicies;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\Accounting\Policies\AccountingCodingNodePolicies;

class AccountingPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        AccountingCodingNode::class => AccountingCodingNodePolicies::class,
        AccountingRecord::class => AccountingRecordPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
