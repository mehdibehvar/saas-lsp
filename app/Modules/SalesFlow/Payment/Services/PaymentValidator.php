<?php

namespace App\Modules\SalesFlow\Payment\Services;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;

class PaymentValidator
{
    /**
     * @throws ProformaException
     */
    public function validate(Payment $payment): bool
    {
        $invoice = $payment->cart;

        if ($this->isInvoiceInvalidForPayment($invoice)) {
            throw ProformaException::isNotApproved();
        }

        if ($this->isAnyInstallmentPaid($payment)) {
            return true;
        }

        return $this->ensureUserHasNotPurchasedCourses($invoice);
    }

    private function isInvoiceInvalidForPayment(Cart $invoice): bool
    {
        return $invoice->status->isDraft() || $invoice->status->isCanceled();
    }

    private function isAnyInstallmentPaid(Payment $payment): bool
    {
        return $payment->is_installment && $payment->cart->payments()
                ->where('status', '=', PaymentStatus::PAID)
                ->count() > 0;
    }

    /**
     * @throws ProformaException
     */
    private function ensureUserHasNotPurchasedCourses(Cart $invoice): bool
    {
        foreach ($invoice->items as $item) {
            if (Enrollment::haveAlreadyEnrolled($item->entity, $invoice->user)) {
                throw ProformaException::userHaveAlreadyEnrolled($item->entity);
            }
        }

        return true;
    }
}
