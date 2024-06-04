<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Services\PayFlow;

use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentErrorCode;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Transformers\PaymentDetailsForSnap;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Shetabit\Multipay\Contracts\ReceiptInterface;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Exceptions\InvoiceNotFoundException;
use Shetabit\Multipay\Exceptions\PurchaseFailedException;
use Shetabit\Multipay\Invoice;
use Shetabit\Multipay\RedirectionForm;
use Shetabit\Payment\Facade\Payment as PaymentFacade;

class PayFlowManager
{
    public function __construct(
        private Payment   $payment,
        private PayHasher $hasher
    ) {
    }

    public function pay(string $hash): PaymentTransferObject
    {
        $redirectUrl = $this->getRedirectUrl();
        $user = $this->payment->cart->user;

        if ($this->payment->status->isPaid()) {
            return $this->managePaidRequest($redirectUrl, 'پرداخت شما قبلا انجام شده است');
        }

        if (! $this->hasher->isHashValid($hash, $this->payment)) {
            return $this->handleInvalidHash($redirectUrl);
        }

        $this->payment->increment('try_count');
        if (0 === $this->payment->amount) {
            return $this->handleZeroAmountPayment($redirectUrl);
        }

        try {
            $result = $this->sendPayRequest();

            return (new PaymentTransferObject(
                $result->getAction(),
                PaymentTransferObject::SUCCESS,
                '',
                $this->payment->source_device,
                $result->getInputs()
            ))
                ->setForm('redirect')
                ->setMethod($result->getMethod());
        } catch (\Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $errorMessage = $e instanceof PurchaseFailedException ? $e->getMessage() :
                'مشکل رخ داده است، لطفا مجددا تلاش کنید.';
            $this->storeError(PaymentErrorCode::PAY_FAILED, $e->getMessage());
            event(new PaymentFailed($this->payment, $user));

            return new PaymentTransferObject(
                $redirectUrl,
                PaymentTransferObject::FAILED,
                $errorMessage,
                $this->payment->source_device,
            );
        }
    }

    public function verify(string $hash, array $params = [], int $tryTime = 0): PaymentTransferObject
    {
        $user = $this->payment->cart->user;
        $redirectUrl = $this->getRedirectUrl();

        if (! $this->hasher->isHashValid($hash, $this->payment)) {
            return $this->handleInvalidHash($redirectUrl);
        }

        if ($this->checkConflictPrice()) {
            return $this->handleConflictPrice($redirectUrl);
        }

        DB::beginTransaction();
        $this->payment = Payment::query()
            ->lockForUpdate()
            ->find($this->payment->id);
        if ($this->payment->status->isPaid()) {
            DB::commit();

            return $this->managePaidRequest($redirectUrl, 'پرداخت با موفقیت انجام شد.', $params);
        }

        try {
            $receipt = $this->verifyPayRequest();
        } catch (\Exception $e) {
            DB::commit();

            if ($this->retryNeeded($e->getCode()) && 0 === $tryTime) {
                return $this->verify($hash, $params, ++$tryTime);
            }

            if (
                str_contains(strtolower($e->getMessage()), 'verified')
                // For the wrong response of Zibal gateway.
                || str_contains(strtolower($e->getMessage()), 'verifed')
            ) {
                return $this->managePaidRequest($redirectUrl, 'پرداخت با موفقیت انجام شد.', $params);
            }

            if (! $e instanceof InvalidPaymentException) {
                $errorMessage = $e->getMessage();
                Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            }

            $this->storeError(PaymentErrorCode::VERIFY_FAILED, $e->getMessage(), $params);
            event(new PaymentFailed($this->payment, $user));

            return new PaymentTransferObject(
                $redirectUrl,
                PaymentTransferObject::FAILED,
                $errorMessage ?? 'مشکلی رخ داده است چناچه مبلغ از حسابتان کسر شده با پشتیبانی تماس بگیرید.',
                $this->payment->source_device,
            );
        }

        $this->updateToPaid($receipt, $params);
        DB::commit();

        return $this->managePaidRequest($redirectUrl, 'پرداخت با موفقیت انجام شد.', $params);
    }

    private function retryNeeded(mixed $status): bool
    {
        $status = is_numeric($status) ? (int) $status : $status;

        return in_array($status, GatewayConfigs::getRetryStatusesForVerify($this->payment->gateway))
            || ! in_array($status, GatewayConfigs::getStatuses($this->payment->gateway));
    }

    private function managePaidRequest(string $redirectUrl, string $message, array $params = []): PaymentTransferObject
    {
        $user = $this->payment->cart->user;

        try {
            DB::beginTransaction();
            if (! $this->payment->cart->status->isPaid()) {
                event(new PaymentPaid($this->payment, $user));
                event(new SalesFlowCompleted($this->payment->cart, $user));
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $this->storeError(PaymentErrorCode::TECHNICAL_FAILED, $e->getMessage(), $params);

            return new PaymentTransferObject(
                $redirectUrl,
                PaymentTransferObject::FAILED,
                'پرداخت شما با موفقیت انجام پذیرفت اما بعد از پرداخت متاسفانه مشکلی رخ داده است لطفا جهت فعال سازی سرویس خریداری شده با تیم پشتیبان تماس بگیرید.',
                $this->payment->source_device,
            );
        }

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::SUCCESS,
            $message,
            $this->payment->source_device
        );
    }

    private function getRedirectUrl(): string
    {
        return str_replace('###payment_id###', (string) $this->payment->id, $this->payment->redirect_url ?? '');
    }

    private function handleInvalidHash(string $redirectUrl): PaymentTransferObject
    {
        $this->storeError(PaymentErrorCode::HASH_FAILED);
        event(new PaymentFailed($this->payment, $this->payment->cart->user));

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            'خطا در روند پرداخت',
            $this->payment->source_device,
        );
    }

    private function handleZeroAmountPayment(string $redirectUrl): PaymentTransferObject
    {
        DB::beginTransaction();
        try {
            $this->payment->verifyPayment()->paid()->save();

            $user = $this->payment->cart->user;
            event(new PaymentPaid($this->payment, $user));
            event(new SalesFlowCompleted($this->payment->cart, $user));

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

    /**
     * @throws \Exception
     */
    private function sendPayRequest(): RedirectionForm
    {
        $gateway = $this->payment->gateway;
        $invoice = new Invoice();
        $invoice->amount($this->payment->amount);
        $invoice->detail('payment', $this->payment);
        if ($gateway->isSnapPay()) {
            $invoice->detail(
                'payment_details',
                PaymentDetailsForSnap::make(request(), $this->payment)
            );
        }

        return PaymentFacade::via($gateway->driver)
            ->config($gateway->auth_info->data)
            ->callbackUrl($this->getCallbackUrl())
            ->purchase($invoice, $this->getCallbackClosure())
            ->pay();
    }

    /**
     * @throws InvoiceNotFoundException
     * @throws \Exception
     */
    private function verifyPayRequest(): ReceiptInterface
    {
        $gateway = $this->payment->gateway;

        return PaymentFacade::via($gateway->driver)
            ->config($gateway->auth_info->data)
            ->amount($this->payment->amount)
            ->transactionId($this->payment->transaction_id)
            ->detail('payment', $this->payment)
            ->verify();
    }

    private function handleConflictPrice(string $redirectUrl): PaymentTransferObject
    {
        $this->storeError(PaymentErrorCode::PRICE_FAILED);
        event(new PaymentFailed($this->payment, $this->payment->cart->user));

        return new PaymentTransferObject(
            $redirectUrl,
            PaymentTransferObject::FAILED,
            'سبد خرید ویرایش شده است. لطفا مجددا پرداخت کنید.',
            $this->payment->source_device,
        );
    }

    private function checkConflictPrice(): bool
    {
        return $this->payment->amount !== $this->payment->cart->final_price;
    }

    /**
     * This closure save payment transaction id.
     */
    private function getCallbackClosure(): \Closure
    {
        $payment = $this->payment;

        return function ($driver, $transactionId) use ($payment) {
            $payment->transaction_id = $transactionId;
            $payment->save();
        };
    }

    private function getCallbackUrl(): string
    {
        return route(
            'payment.verify',
            [
                'payment' => $this->payment->id,
                'hash' => $this->hasher->makeHash($this->payment),
            ]
        );
    }

    private function storeError(PaymentErrorCode $errorCode, string $errorMessage = null, array $params = []): void
    {
        $this->payment->params = $params;
        $this->payment->addErrorMessage($errorMessage ?? $errorCode->toPersian());
        $this->payment->error_code = $errorCode;
        $this->payment->save();
    }

    private function updateToPaid(ReceiptInterface $receipt, array $params = []): void
    {
        $this->payment->ref_id = $receipt->getReferenceId();
        $this->payment->params = $params;
        $this->payment->error_code = null;
        $this->payment->verified_at = now();
        $this->payment->status = PaymentStatus::PAID;
        $this->payment->save();
    }
}
