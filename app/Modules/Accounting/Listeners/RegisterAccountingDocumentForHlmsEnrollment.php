<?php

namespace App\Modules\Accounting\Listeners;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Foundation\Bus\Dispatchable;

class RegisterAccountingDocumentForHlmsEnrollment
{
    use Dispatchable;

    public function __construct(protected CartItem $item, protected User $user)
    {
    }

    public function handle()
    {
    }

    public function issueDocument1(AccountingAccount $account)
    {

    }
}
