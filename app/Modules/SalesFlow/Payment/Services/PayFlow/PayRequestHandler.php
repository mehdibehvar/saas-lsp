<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Payment\Services\PayFlow;

use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentErrorCode;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Transformers\PaymentDetailsForSnap;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Shetabit\Multipay\Exceptions\PurchaseFailedException;
use Shetabit\Multipay\Invoice;
use Shetabit\Multipay\RedirectionForm;
use Shetabit\Payment\Facade\Payment as PaymentFacade;

class PayRequestHandler
{
    private PayFlowUtils $payFlowUtils;

    public function __construct(
        private Payment $payment,
    ) {
        $this->payFlowUtils = resolve(PayFlowUtils::class, [
            'payment' => $this->payment,
        ]);
    }

    public function pay(string $hash): PaymentTransferObject
    {
        $redirectUrl = $this->payFlowUtils->getRedirectUrl();

        $errorResponse = $this->validatePayment($hash, $redirectUrl);
        if (null !== $errorResponse) {
            return $errorResponse;
        }

        $this->payment->increment('try_count');

        if ($this->isZeroAmount()) {
            return $this->handleZeroAmountPayment($redirectUrl);
        }

        return $this->processPayment($redirectUrl);
    }

    private function validatePayment(string $hash, string $redirectUrl): ?PaymentTransferObject
    {
        $cart = $this->payment->cart;
        if (empty($cart)) {
            return $this->payFlowUtils->handleDeletedCart($redirectUrl);
        }

        if ($this->payFlowUtils->cartIsExpired()) {
            return $this->payFlowUtils->handleExpiredCart($redirectUrl);
        }

        if ($this->payFlowUtils->cartIsDisapproved()) {
            return $this->payFlowUtils->handleDisapprovedCart($redirectUrl);
        }

        if ($this->payFlowUtils->cartIsCanceled()) {
            return $this->payFlowUtils->handleCanceledCart($redirectUrl);
        }

        if ($this->payFlowUtils->checkSnappayGatewayForInstallment()) {
            return $this->payFlowUtils->handleSnappayInstallmentError($redirectUrl);
        }

        if ($this->payFlowUtils->isPaymentAlreadyPaid()) {
            return $this->payFlowUtils->managePaidRequest($redirectUrl, 'پرداخت شما قبلا انجام شده است');
        }

        if ($this->payFlowUtils->isCartFullyPaid()) {
            return $this->handleCartPaid($redirectUrl);
        }

        if (!$this->payFlowUtils->isHashValid($hash)) {
            return $this->payFlowUtils->handleInvalidHash($redirectUrl);
        }

        return null;
    }

    private function isZeroAmount(): bool
    {
        return 0 === $this->payment->amount;
    }

    private function processPayment(string $redirectUrl): PaymentTransferObject
    {
        try {
            $result = $this->sendPayRequest();

            return $this->buildSuccessResponse($result);
        } catch (\Exception $exception) {
            return $this->handlePaymentException($exception, $redirectUrl);
        }
    }

    private function buildSuccessResponse(RedirectionForm $result): PaymentTransferObject
    {
        return (new PaymentTransferObject(
            $result->getAction(),
            PaymentTransferObject::SUCCESS,
            '',
            $this->payment->source_device,
            $result->getInputs()
        ))
            ->setForm('redirect')
            ->setMethod($result->getMethod())
        ;
    }

    private function handlePaymentException(\Exception $exception, string $redirectUrl): PaymentTransferObject
    {
        Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
        $this->payFlowUtils->storeError(PaymentErrorCode::PAY_FAILED, $exception->getMessage());
        $errorMessage = $this->payFlowUtils->dispatchPaymentFailed();
        if (null === $errorMessage) {
            $errorMessage = $exception instanceof PurchaseFailedException
                ? $exception->getMessage()
                : 'مشکل رخ داده است، لطفا مجددا تلاش کنید.';
        }

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            $errorMessage,
            $this->payment->source_device
        );
    }

    private function handleZeroAmountPayment(string $redirectUrl): PaymentTransferObject
    {
        DB::beginTransaction();

        try {
            $this->payment->verified_at = now();
            $this->payment->status      = PaymentStatus::PAID;
            $this->payment->save();

            $user = $this->payment->cart->user;
            event(new PaymentPaid($this->payment, $user));
            event(new SalesFlowCompleted($this->payment->cart, $this->payment, $user));

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::SUCCESS,
            'ثبت نام شما انجام شد.',
            $this->payment->source_device
        );
    }

    private function sendPayRequest(): RedirectionForm
    {
        $gateway = $this->payment->gateway;
        $invoice = $this->buildInvoice($gateway);

        return PaymentFacade::via($gateway->driver)
            ->config($gateway->auth_info->data)
            ->callbackUrl($this->payFlowUtils->getCallbackUrl())
            ->purchase($invoice, $this->getCallbackClosure())
            ->pay()
        ;
    }

    private function buildInvoice($gateway): Invoice
    {
        $invoice = new Invoice();
        $invoice->amount($this->payment->amount);
        $invoice->detail('payment', $this->payment);

        if ($gateway->isSnapPay()) {
            $invoice->detail(
                'payment_details',
                PaymentDetailsForSnap::make(request(), $this->payment)
            );
        }

        return $invoice;
    }

    private function getCallbackClosure(): \Closure
    {
        $payment = $this->payment;

        return static function ($driver, $transactionId) use ($payment): void {
            $payment->transaction_id = $transactionId;
            $payment->save();
        };
    }

    private function handleCartPaid(string $redirectUrl): PaymentTransferObject
    {
        $defaultMessage = 'سبد مورد نظر شما قبلا پرداخت شده است.';
        $this->payFlowUtils->storeError(PaymentErrorCode::PAY_FAILED, $defaultMessage);
        $errorMessage = $this->payFlowUtils->dispatchPaymentFailed();

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            $errorMessage ?? $defaultMessage,
            $this->payment->source_device,
        );
    }
}
