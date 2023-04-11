<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Policies\DocumentPolicies;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\Accounting\Policies\AccountPolicies;

class AccountingPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        AccountingAccount::class => AccountPolicies::class,
        AccountingDocument::class => DocumentPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
