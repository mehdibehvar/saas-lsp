<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Listeners\RegisterAccountingDocumentAfterSalesFlowCompleted;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class AccountingEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        SalesFlowCompleted::class => [RegisterAccountingDocumentAfterSalesFlowCompleted::class]
    ];
}
