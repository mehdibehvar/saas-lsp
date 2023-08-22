<?php

namespace App\Modules\Accounting\Listeners;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use Illuminate\Foundation\Bus\Dispatchable;

class RegisterAccountingDocumentForLmsEnrollment
{
    use Dispatchable;

    public function __construct(protected CartItem $item, protected User $user)
    {
    }

    public function handle()
    {
        $amount = $this->item->cart->final_price;
        if ($amount <= 0) {
            return;
        }
        $this->issuePayDocument($amount);
        $this->issueBuyDocument($amount);
    }

    public function issuePayDocument(int $amount)
    {
        $document = AccountingDocument::new(
            $this->item, $this->user, DocumentType::Sale,
            "سند پرداخت {$this->item->entity->title}"
        );

        /**
         * 9 code 11020101 is 'حساب کاربر'
         * 6 code 11010301 is 'درگاه زرین پال'
         */
        $document->setDocumentParams(['item' => $this->item])
            // The user's account is credited.
            ->newRecord(9, $amount, 0, $this->user->id)
            // The payment gateway is debited.
            ->newRecord(6, 0, $amount);
    }

    public function issueBuyDocument(int $amount)
    {
        $document = AccountingDocument::new(
            $this->item, $this->user, DocumentType::Sale,
            "سند خرید {$this->item->entity->title}"
        );

        // Value added tax percentage
        $vat = setting('value_added_tax_percentage', 9) / 100;
        $amountVat = ceil(($amount / (1 + $vat)) * $vat);
        $price = $amount - $amountVat;
        /**
         * 9 code 11020101 is 'حساب کاربر'
         * 61 code 410101 is 'درآمد فروش دوره LMS'
         * 42 code 210205 is 'مالیات بر ارزش افزوده پرداختنی'
         */
        $document->setDocumentParams(['item' => $this->item, 'user' => $this->user])
            // The user's account is debited.
            ->newRecord(9, 0, $amount, $this->user->id)
            // Real price are credited.
            ->newRecord(61, $price, 0)
            // Tax is credited.
            ->newRecord(42, $amountVat, 0);

        /* @var LMSProduct $lmsProduct */
        $lmsProduct = $this->item->entity;
        $teachers = $lmsProduct->teachers;
        if ($teachers) {
            foreach ($teachers as $teacher) {
                if (!isset($teacher['id']) || !isset($teacher['share']) || intval($teacher['share']) <= 0) {
                    continue;
                }
                $teacherShare = ceil($price * (intval($teacher['share']) / 100));
                /**
                 * 88 code 61020101 is 'هزینه مدرس'
                 * 30 code 21010101 is 'حساب مدرس'
                 */
                // Operating costs -> Course production cost -> teacher cost is debited.
                $document->newRecord(88, 0, $teacherShare, $teacher['id']);
                // The teacher share is credited.
                $document->newRecord(30, $teacherShare, 0, $teacher['id']);
            }
        }
    }
}
