<?php

namespace App\Modules\SalesFlow\Payment\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Repositories\PaymentRepository;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;

class PaymentService
{
    public function __construct(
        private readonly PaymentRepository $repository,
        private readonly CartRepository    $cartRepository,
        private readonly PaymentValidator  $paymentValidator,
    ) {
    }

    /**
     * @throws \App\Modules\SalesFlow\Receivable\Exceptions\ProformaException
     */
    public function updateToPaid(
        Payment $payment,
        User    $actor,
    ): Payment {
        $this->validateProformaType($payment);

        if ($payment->status->isPaid()) {
            return $payment;
        }

        $this->paymentValidator->validate($payment);

        return $this->setPaymentStatusToPaid($payment, $actor);
    }

    private function setPaymentStatusToPaid(
        Payment $payment,
        User    $actor
    ): Payment {
        $payment = $this->repository->update(
            [
                'status' => PaymentStatus::PAID,
                'verified_at' => now(),
                'verified_by' => $actor->id,
            ],
            $payment->id
        );

        $this->cartRepository->update(
            [
                'type' => CartType::INVOICE,
            ],
            $payment->cart_id
        );
        $user = $payment->cart->user;
        event(new PaymentPaid($payment, $user));
        event(new SalesFlowCompleted($payment->cart, $payment, $user));

        return $payment;
    }

    /**
     * @throws \App\Modules\SalesFlow\Receivable\Exceptions\ProformaException
     */
    private function validateProformaType(Payment $payment): void
    {
        if ($payment->cart->type->isCart()) {
            throw ProformaException::invalidProformaType();
        }
    }
}
