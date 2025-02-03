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
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayFlowUtils
{
    public function __construct(
        private Payment $payment,
        private PayHasher $hasher
    ) {
    }

    public function getCallbackUrl(): string
    {
        return route('payment.verify', [
            'payment' => $this->payment->id,
            'hash'    => $this->hasher->makeHash($this->payment),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return str_replace(
            '###payment_id###',
            (string) $this->payment->id,
            $this->payment->redirect_url ?? ''
        );
    }

    public function isPaymentAlreadyPaid(): bool
    {
        return $this->payment->status->isPaid();
    }

    public function isCartFullyPaid(): bool
    {
        $cart = $this->payment->cart;

        return $cart->status->isPaid()
            && $cart->final_price === $this->totalPaidAmount();
    }

    public function checkConflictPrice(): bool
    {
        $cart = $this->payment->cart;
        if ($cart->type->isCart()) {
            return $this->payment->amount !== $cart->final_price;
        }

        return $this->totalAmount() !== $cart->final_price;
    }

    public function isHashValid(string $hash): bool
    {
        return !empty($hash) && $this->hasher->isHashValid($hash, $this->payment);
    }

    public function handleInvalidHash(string $redirectUrl): PaymentTransferObject
    {
        $this->storeError(PaymentErrorCode::HASH_FAILED);
        $errorMessage = $this->dispatchPaymentFailed();

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            $errorMessage ?? 'خطا در روند پرداخت',
            $this->payment->source_device
        );
    }

    public function dispatchPaymentFailed(): ?string
    {
        if (empty($this->payment->cart)) {
            return 'سبد خرید حذف شده است.';
        }

        try {
            event(new PaymentFailed($this->payment, $this->payment->cart->user));
        } catch (CartException $exception) {
            return $exception->getMessage();
        }

        return null;
    }

    public function handleDeletedCart(string $redirectUrl): PaymentTransferObject
    {
        $this->storeError(PaymentErrorCode::DELETED_CART);

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            'کاربر گرامی، سبد خرید مورد نظر حذف شده است.',
            $this->payment->source_device
        );
    }

    public function cartIsExpired(): bool
    {
        $cart = $this->payment->cart;
        $expiresAt = $cart->expires_at;

        return $cart->type->isProforma() && $expiresAt && $expiresAt->isPast();
    }

    public function cartIsDisapproved(): bool
    {
        $cart = $this->payment->cart;

        return $cart->type->isProforma() && null === $cart->checked_at;
    }

    public function cartIsCanceled(): bool
    {
        $cart = $this->payment->cart;

        return $cart->status->isCanceled();
    }

    public function checkSnappayGatewayForInstallment(): bool
    {
        return $this->payment->is_installment && $this->payment->gateway->isSnapPay();
    }

    public function handleExpiredCart(string $redirectUrl): PaymentTransferObject
    {
        $this->storeError(PaymentErrorCode::EXPIRED_CART);

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            'کاربر گرامی، پیش فاکتور مورد نظر منقضی شده است. در صورت لزوم برای صدور پیش‌فاکتور جدید با پشتیبانی تماس بگیرید',
            $this->payment->source_device
        );
    }

    public function handleDisapprovedCart(string $redirectUrl): PaymentTransferObject
    {
        $this->storeError(PaymentErrorCode::DISAPPROVED_CART);

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            'کاربر گرامی، پیش فاکتور مورد نظر هنوز تایید نشده است. در صورت لزوم برای پیگیری با پشتیبانی تماس بگیرید',
            $this->payment->source_device
        );
    }

    public function handleCanceledCart(string $redirectUrl): PaymentTransferObject
    {
        $cart = $this->payment->cart;
        $this->storeError(PaymentErrorCode::CANCELED_CART);
        $message = $cart->type->isCart()
            ? 'کاربر گرامی، سبد خرید شما لغو شده است جهت خرید محصول مورد نظر لطفا مجددا اقدام کنید.'
            : 'کاربر گرامی، فاکتور خرید شما لغو شده است لطفا جهت صدور مجدد فاکتور با تیم پشتیبانی تماس بگیرید.';

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            $message,
            $this->payment->source_device
        );
    }

    public function handleSnappayInstallmentError(string $redirectUrl): PaymentTransferObject
    {
        $this->storeError(PaymentErrorCode::SNAPPAY_INSTALLMENT);

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            'خطا در روند پرداخت',
            $this->payment->source_device
        );
    }

    public function managePaidRequest(string $redirectUrl, string $message, array $params = []): PaymentTransferObject
    {
        $user = $this->payment->cart->user;

        try {
            DB::beginTransaction();
            event(new PaymentPaid($this->payment, $user));
            event(new SalesFlowCompleted($this->payment->cart, $this->payment, $user));
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $this->storeError(PaymentErrorCode::TECHNICAL_FAILED, $exception->getMessage(), $params);

            return new PaymentTransferObject(
                $redirectUrl,
                PaymentTransferObject::FAILED,
                trans('payment::errors.failed_after_paid_message'),
                $this->payment->source_device
            );
        }

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::SUCCESS,
            $message,
            $this->payment->source_device
        );
    }

    public function storeError(
        PaymentErrorCode $errorCode,
        ?string $errorMessage = null,
        array $params = []
    ): void {
        $this->payment->params = $params;
        $this->addErrorMessage($errorMessage ?? $errorCode->toPersian());
        $this->payment->error_code = $errorCode;
        $this->payment->save();
    }

    private function totalPaidAmount(): int
    {
        return (int) $this->payment->cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->sum('amount')
        ;
    }

    private function totalAmount(): int
    {
        return (int) $this->payment->cart->payments()
            ->sum('amount')
        ;
    }

    private function addErrorMessage(string $message): void
    {
        $errors                        = $this->payment->error_messages;
        $errors[]                      = $message;
        $this->payment->error_messages = $errors;
    }
}
