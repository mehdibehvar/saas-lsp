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
        $account = AccountingAccount::findByTitle('درآمد فروش دوره HLMS');
        $this->issueDocument1($account);

    }

    public function issueDocument1(AccountingAccount $account)
    {
        $document = AccountingDocument::new($this->item, $this->user, DocumentType::Sale, 'توضیحات1', 'توضیحات2');

        $document
            ->setRequiredParams(['item' => $this->item, 'user' => $this->user, 'account' => $account])
            ->newRecord($this->item->cart->final_price, 0, 'خرید دوره '.$this->item->entity->name_fa)
            ->newRecord( 0, 10000, 'مالیات');
    }
}
