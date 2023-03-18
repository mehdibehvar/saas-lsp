<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Policies\AccountingCodingPolicies;
use App\Modules\Accounting\Policies\AccountingRecordPolicies;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class AccountingPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        AccountingCoding::class => AccountingCodingPolicies::class,
        AccountingRecord::class => AccountingRecordPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
