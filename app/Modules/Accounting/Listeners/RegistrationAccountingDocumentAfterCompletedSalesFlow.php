<?php

namespace App\Modules\Accounting\Listeners;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Events\CompletedSalesFlow;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\Shop\Entities\Product as ShopProduct;
use Illuminate\Database\Eloquent\Model;

class RegistrationAccountingDocumentAfterCompletedSalesFlow
{
    public function handle(CompletedSalesFlow $event)
    {
        $user = $event->user;
        $cart = $event->cart;
        /* @var Payment $payment */
        $payment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)->first();

        /* @var CartItem $item */
        foreach ($cart->items as $item) {
            $entity = $item->entity;

            $document = new AccountingDocument();
            $document->doc_id = AccountingDocument::newDocId();
            $document->user_id = $user->getKey();
            $document->entity_type = $entity->getMorphClass();
            $document->entity_id = $entity->getKey();
            $document->payment_id = $payment?->getKey();
            $document->type = DocumentType::Sale;
            $document->paid_at = $payment->verified_at;
            $document->save();

            $record = new AccountingRecord();
            $record->document_id = $document->getKey();
            $record->account_id = $this->getRelatedAccountId($entity);
            $record->user_id = $user->getKey();
            $record->entity_type = $entity->getMorphClass();
            $record->entity_id = $entity->getKey();
            $record->row_order = 1;
            $record->creditor_amount = $cart->final_price;
            $record->save();
        }
    }

    private function getRelatedAccountId(Model $entity): ?int
    {
        /* @var ?AccountingAccount $account */
        if (get_class($entity) == LMSProduct::class) {
            $account = AccountingAccount::query()
                ->where('title', '=', 'درآمد فروش دوره LMS')
                ->first();
        }

        if (get_class($entity) == HLMSCourse::class) {
            $account = AccountingAccount::query()
                ->where('title', '=', 'درآمد فروش دوره HLMS')
                ->first();
        }

        if (get_class($entity) == ShopProduct::class) {
            $account = AccountingAccount::query()
                ->where('title', '=', 'درآمد فروشگاه اینترنتی')
                ->first();
        }

        return $account?->getKey();
    }
}
