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
        $this->issuePayDocument();
        $this->issueBuyDocument();
    }

    public function issuePayDocument()
    {
        $document = AccountingDocument::new(
            $this->item, $this->user, DocumentType::Sale,
            "خرید دوره LMS {$this->item->entity->title}", 'سند اول'
        );

        $amount = $this->item->cart->final_price;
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

    public function issueBuyDocument()
    {
        $document = AccountingDocument::new(
            $this->item, $this->user, DocumentType::Sale,
            "خرید دوره LMS {$this->item->entity->title}", 'سند دوم'
        );

        $amount = $this->item->cart->final_price;
        // Value added tax percentage
        $vat = setting('value_added_tax_percentage', 9);
        $amountVat = $amount * ($vat / 100);
        $grossSale = $amount - $amountVat;
        /**
         * 9 code 11020101 is 'حساب کاربر'
         * 61 code 410101 is 'درآمد فروش دوره LMS'
         * 42 code 210205 is 'مالیات بر ارزش افزوده پرداختنی'
         */
        $document->setDocumentParams(['item' => $this->item, 'user' => $this->user])
            // The user's account is debited.
            ->newRecord(9, 0, $amount, $this->user->id)
            // Gross sales are credited.
            ->newRecord(61, $grossSale, 0)
            // Tax is credited.
            ->newRecord(42, $amountVat, 0);

        /* @var LMSProduct $lmsProduct */
        $lmsProduct = $this->item->entity;
        $teachers = $lmsProduct->teachers;
        if ($teachers) {
            foreach ($teachers as $teacher) {
                $teacherShare = $grossSale * ($teacher['share'] / 100);
                /**
                 * 88 code 61020101 is 'هزینه مدرس'
                 * 30 code 21010101 is 'حساب مدرس'
                 */
                // Operating costs -> Course production cost -> teacher cost is debited.
                $document->newRecord(88, 0, $teacherShare, $teacher['id'] ?? null);
                // The teacher share is credited.
                $document->newRecord(30, $teacherShare, 0, $teacher['id'] ?? null);
            }
        }
    }
}
