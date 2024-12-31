<?php

namespace App\Modules\SalesFlow\Payment\Services;

use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;
use App\Modules\SalesFlow\Payment\Repositories\PaymentRepository;

class PaymentService
{
    public function __construct(
        private PaymentRepository $repository,
        private CartRepository $cartRepository,
    ) {
    }

    public function update(Payment $payment, bool $status): Payment
    {
        // TODO add another logic for update payment
        if ($payment->status === PaymentStatus::PAID) {
            throw PaymentException::paymentHasAlreadyPaid();
        }
        $payment = $this->repository->update([
            'status' => $status ? PaymentStatus::PAID : PaymentStatus::UNPAID,
            'verified_at' => now()
        ], $payment->id);

        $this->cartRepository->update([
            'type' => $status ? CartType::INVOICE : $payment->cart->type
        ], $payment->cart_id);

        return $payment;
    }
}