<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Policies\AccountingRecordPolicies;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\Accounting\Policies\AccountPolicies;

class AccountingPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        AccountingAccount::class => AccountPolicies::class,
        AccountingRecord::class => AccountingRecordPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
