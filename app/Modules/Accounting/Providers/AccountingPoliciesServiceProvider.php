<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Policies\DocumentPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\Accounting\Policies\AccountPolicy;

class AccountingPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        AccountingAccount::class => AccountPolicy::class,
        AccountingDocument::class => DocumentPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
