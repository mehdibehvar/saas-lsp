<?php

namespace App\Modules\Accounting\Listeners;

use App\Modules\SalesFlow\Cart\Events\CompletedSalesFlow;

class RegistrationAccountingDocumentAfterCompletedSalesFlow
{
    public function handle(CompletedSalesFlow $event)
    {
        
    }
}
