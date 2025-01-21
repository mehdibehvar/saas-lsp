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

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentErrorCode;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Shetabit\Multipay\Contracts\ReceiptInterface;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Payment\Facade\Payment as PaymentFacade;

class VerifyRequestHandler
{
    private PayFlowUtils $payFlowUtils;

    public function __construct(
        private Payment $payment,
    ) {
        $this->payFlowUtils = resolve(PayFlowUtils::class, [
            'payment' => $this->payment,
        ]);
    }

    public function verify(string $hash, array $params = [], int $tryTime = 0): PaymentTransferObject
    {
        $redirectUrl = $this->payFlowUtils->getRedirectUrl();

        if (empty($this->payment->cart)) {
            return $this->payFlowUtils->handleDeletedCart($redirectUrl);
        }

        if (!$this->payFlowUtils->isHashValid($hash)) {
            return $this->payFlowUtils->handleInvalidHash($redirectUrl);
        }

        if ($this->checkConflictPrice()) {
            return $this->handleConflictPrice($redirectUrl);
        }

        return $this->processVerification($hash, $params, $tryTime, $redirectUrl);
    }

    private function processVerification(
        string $hash,
        array $params,
        int $tryTime,
        string $redirectUrl
    ): PaymentTransferObject {
        DB::beginTransaction();
        $this->payment = Payment::query()->lockForUpdate()->find($this->payment->id);

        if ($this->payFlowUtils->isPaymentAlreadyPaid()) {
            DB::commit();

            return $this->payFlowUtils->managePaidRequest(
                $redirectUrl,
                'پرداخت با موفقیت انجام شد.',
                $params
            );
        }

        try {
            $receipt = $this->verifyPayRequest();
        } catch (\Exception $exception) {
            DB::commit();

            return $this->handleVerificationException(
                $exception,
                $hash,
                $params,
                $tryTime,
                $redirectUrl
            );
        }

        $this->updateToPaid($receipt, $params);
        DB::commit();

        return $this->payFlowUtils->managePaidRequest(
            $redirectUrl,
            'پرداخت با موفقیت انجام شد.',
            $params
        );
    }

    private function handleVerificationException(
        \Exception $exception,
        string $hash,
        array $params,
        int $tryTime,
        string $redirectUrl
    ): PaymentTransferObject {
        if ($this->retryNeeded($exception->getCode()) && 0 === $tryTime) {
            return $this->verify($hash, $params, ++$tryTime);
        }

        return $this->handleVerificationError($exception, $params, $redirectUrl);
    }

    private function handleVerificationError(
        \Exception $exception,
        array $params,
        string $redirectUrl
    ): PaymentTransferObject {
        if ($this->isVerifiedMessage($exception->getMessage())) {
            return $this->payFlowUtils->managePaidRequest(
                $redirectUrl,
                'پرداخت با موفقیت انجام شد.',
                $params
            );
        }

        return $this->buildFailedVerificationResponse($exception, $params, $redirectUrl);
    }

    private function isVerifiedMessage(string $message): bool
    {
        return str_contains(strtolower($message), 'verified') || str_contains(strtolower($message), 'verifed');
    }

    private function buildFailedVerificationResponse(
        \Exception $exception,
        array $params,
        string $redirectUrl
    ): PaymentTransferObject {
        if (!$exception instanceof InvalidPaymentException) {
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
        }

        $this->payFlowUtils->storeError(
            PaymentErrorCode::VERIFY_FAILED,
            $exception->getMessage(),
            $params
        );
        $errorMessage = $this->payFlowUtils->dispatchPaymentFailed();

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            $errorMessage ?? 'مشکلی رخ داده است چناچه مبلغ از حسابتان کسر شده با پشتیبانی تماس بگیرید.',
            $this->payment->source_device
        );
    }

    private function retryNeeded(mixed $status): bool
    {
        $status = is_numeric($status) ? (int) $status : $status;

        return \in_array($status, GatewayConfigs::getRetryStatusesForVerify($this->payment->gateway), true)
            || !\in_array($status, GatewayConfigs::getStatuses($this->payment->gateway), true);
    }

    private function verifyPayRequest(): ReceiptInterface
    {
        $gateway = $this->payment->gateway;

        return PaymentFacade::via($gateway->driver)
            ->config($gateway->auth_info->data)
            ->amount($this->payment->amount)
            ->transactionId($this->payment->transaction_id)
            ->detail('payment', $this->payment)
            ->verify()
        ;
    }

    private function handleConflictPrice(string $redirectUrl): PaymentTransferObject
    {
        $this->payFlowUtils->storeError(PaymentErrorCode::PRICE_FAILED);
        $errorMessage = $this->payFlowUtils->dispatchPaymentFailed();

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            $errorMessage ?? 'سبد خرید ویرایش شده است. لطفا مجددا پرداخت کنید.',
            $this->payment->source_device
        );
    }

    private function checkConflictPrice(): bool
    {
        $cart = $this->payment->cart;
        if ($cart->type->isCart()) {
            return $this->payment->amount !== $cart->final_price;
        }

        if ($cart->type->isProforma()) {
            if (false === $cart->is_installment) {
                return true;
            }

            if ($cart->final_price !== $this->payment->amount) {
                return true;
            }

            $totalAmount = (int) $cart->payments()
                ->where('is_installment', '=', true)
                ->sum('amount');

            return $totalAmount !== $cart->final_price;
        }

        return true;
    }

    private function updateToPaid(ReceiptInterface $receipt, array $params = []): void
    {
        $this->payment->ref_id      = $receipt->getReferenceId();
        $this->payment->params      = $params;
        $this->payment->error_code  = null;
        $this->payment->verified_at = now();
        $this->payment->status      = PaymentStatus::PAID;
        $this->payment->save();
    }
}
