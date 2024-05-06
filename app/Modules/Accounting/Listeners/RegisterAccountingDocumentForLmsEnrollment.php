<?php

namespace App\Modules\Accounting\Listeners;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use Illuminate\Foundation\Bus\Dispatchable;

class RegisterAccountingDocumentForLmsEnrollment
{
    use Dispatchable;

    public function __construct(protected CartItem $item, protected User $user)
    {
    }

    public function handle()
    {
        $amount = $this->item->final_price;
        if ($amount <= 0) {
            return;
        }

        $this->issuePayDocument($amount);
    }

    public function issuePayDocument(int|float $amount)
    {
        $successPayment = $this->item->cart->successPayment();
        $userMorphClass = $this->user->getMorphClass();
        $gateway = $successPayment->gateway ?? null;
        $paymentAt = $successPayment->verified_at;
        $document = AccountingDocument::new(
            $this->item,
            $this->user,
            DocumentType::Sale,
            $amount,
            "سند پرداخت {$this->item->entity_title}"
        );

        // Value added tax percentage
        $vat = intval(setting('value_added_tax_percentage', 9)) / 100;
        $amountVat = round(($amount / (1 + $vat)) * $vat);
        $price = $amount - $amountVat;
        if (($feePercentage = GatewayConfigs::getFeePercentage($gateway)) > 0) {
            $installmentSalesFee = $price * ($feePercentage / 100);
            $price = $price - $installmentSalesFee;
        }

        /**
         * 9 code 11020101 is 'حساب کاربر'
         * 6 code 11010301 is 'درگاه زرین پال'
         * 9 code 11020101 is 'حساب کاربر'
         * 61 code 410101 is 'درآمد فروش دوره LMS'
         * 42 code 210205 is 'مالیات بر ارزش افزوده پرداختنی'
         *
         * 88 code 61020101 is 'هزینه مدرس'
         * 30 code 21010101 is 'حساب مدرس'
         *
         * 123 code 610302 is 'هزینه فروش اقساطی'
         */
        $document
            // The payment gateway is debited.
            ->newRecord(6, 0, $amount, $paymentAt, $gateway?->getMorphClass(), $gateway?->getKey())
            // The user's account is credited.
            ->newRecord(9, $amount, 0, $paymentAt, $userMorphClass, $this->user->getKey());

        $document
            // The user's account is debited.
            ->newRecord(9, 0, $amount, $paymentAt, $userMorphClass, $this->user->getKey())
            // Real price are credited.
            ->newRecord(61, $price, 0, $paymentAt, $this->item->entity->getMorphClass(), $this->item->entity_id)
            // Tax is credited.
            ->newRecord(42, $amountVat, 0, $paymentAt);

        if (isset($installmentSalesFee)) {
            $document->newRecord(123, $installmentSalesFee, 0, $paymentAt);
        }

        /** @var LMSProduct $lmsProduct */
        $lmsProduct = $this->item->entity;
        $teachers = $lmsProduct->userFaculty()->wherePivot('type', FacultyType::Teacher)->get();
        if ($teachers->isNotEmpty()) {
            foreach ($teachers as $teacher) {
                if ($teacher->pivot->share <= 0) {
                    continue;
                }
                $teacherShare = round($price * (intval($teacher->pivot->share) / 100));
                // Operating costs -> Course production cost -> teacher cost is debited.
                $document->newRecord(88, 0, $teacherShare, $paymentAt, $userMorphClass, $teacher->id);
                // The teacher share is credited.
                $document->newRecord(30, $teacherShare, 0, $paymentAt, $userMorphClass, $teacher->id);
            }
        }
    }

}
