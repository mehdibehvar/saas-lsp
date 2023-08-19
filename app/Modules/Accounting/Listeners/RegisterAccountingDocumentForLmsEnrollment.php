<?php

namespace App\Modules\Accounting\Listeners;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Foundation\Bus\Dispatchable;

class RegisterAccountingDocumentForLmsEnrollment
{
    use Dispatchable;

    public function __construct(protected CartItem $item, protected Payment $payment, protected User $user)
    {
    }

    public function handle()
    {
        $account = AccountingAccount::findByTitle('درآمد فروش دوره LMS');
        $this->issueDocument1($account);

    }

    public function issueDocument1(AccountingAccount $account)
    {
        $document = AccountingDocument::newSaleDoc($this->item, $this->user, 'توضیحات1', 'توضیحات2');

        $document
            ->setRequiredParams(['item' => $this->item, 'user' => $this->user, 'account' => $account])
            ->newRecord($this->item->cart->final_price, 0, 'خرید دوره '.$this->item->entity->name_fa)
            ->newRecord( 0, 10000, 'مالیات');
    }
}
