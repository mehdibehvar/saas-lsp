<?php

namespace App\Modules\SalesFlow\Payment\Services;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentErrorCode;
use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Exceptions\PurchaseFailedException;
use Shetabit\Multipay\Invoice;
use Shetabit\Multipay\RedirectionForm;
use Shetabit\Payment\Facade\Payment as PaymentFacade;

class PaymentService
{
    public function init(Cart $cart, string $ip, string $redirectUrl, string $gatewayName = null): Payment
    {
        $this->updateCart($cart, CartStatus::PENDING);

        $gateway = Gateway::getCurrent($gatewayName);

        return $this->createPayment($cart, $gateway, $ip, $redirectUrl);
    }

    public function pay(Payment $payment, string $hash): PaymentTransferObject
    {
        $redirectUrl = $this->getRedirectUrl($payment);
        if (! $this->checkHash($payment, $hash)) {
            $this->updatePayment($payment, PaymentStatus::UNPAID, null, [], PaymentErrorCode::HASH_FAILED);

            return (new PaymentTransferObject(
                'callback',
                PaymentTransferObject::FAILED,
                'خطا در روند پرداخت',
                $redirectUrl,
                'GET',
                ['status' => PaymentTransferObject::FAILED],
                $payment->source_device
            ));
        }

        if (0 === $payment->amount) {
            $user = $payment->cart->user;
            $payment = $this->updatePayment($payment, PaymentStatus::PAID);

            event(new PaymentPaid($payment, $user));
            event(new SalesFlowCompleted($payment->cart, $user));

            return new PaymentTransferObject(
                'callback',
                PaymentTransferObject::SUCCESS,
                'ثبت نام شما انجام شد.',
                $redirectUrl,
                'GET',
                ['status' => PaymentTransferObject::SUCCESS],
                $payment->source_device
            );
        }

        $callbackUrl = route(
            'payment.callback',
            ['payment' => $payment->id, 'hash' => $this->makeHash($payment)]
        );
        $callback = function ($driver, $transactionId) use ($payment) {
            $payment->transaction_id = $transactionId;
            $payment->save();
        };
        $gateway = $payment->gateway;

        try {
            /** @var RedirectionForm $result */
            $result = PaymentFacade::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->callbackUrl($callbackUrl)
                ->purchase((new Invoice)->amount($payment->amount), $callback)
                ->pay();

            return (new PaymentTransferObject(
                'redirect',
                PaymentTransferObject::SUCCESS,
                '',
                $result->getAction(),
                $result->getMethod(),
                $result->getInputs(),
                $payment->source_device
            ));
        } catch (Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            $errorMessage = $e instanceof PurchaseFailedException ? $e->getMessage() :
                'مشکل رخ داده است، لطفا مجددا تلاش کنید.';

            $this->updatePayment(
                $payment,
                PaymentStatus::UNPAID,
                null,
                [],
                PaymentErrorCode::PAY_FAILED,
                $errorMessage
            );

            return (new PaymentTransferObject(
                'callback',
                PaymentTransferObject::FAILED,
                $errorMessage,
                $redirectUrl,
                'GET',
                ['status' => PaymentTransferObject::FAILED],
                $payment->source_device
            ));
        }
    }

    public function verify(Payment $payment, string $hash, array $params = []): PaymentTransferObject
    {
        $redirectUrl = $this->getRedirectUrl($payment);

        if ($payment->cart->status->isPaid()) {
            $status = PaymentTransferObject::SUCCESS;

            return (new PaymentTransferObject(
                'callback',
                $status,
                'پرداخت با موفقیت انجام شد.',
                $redirectUrl,
                'GET',
                ['status' => $status],
                $payment->source_device
            ));
        }

        if (! $this->checkHash($payment, $hash)) {
            $this->updatePayment(
                $payment,
                PaymentStatus::UNPAID,
                null,
                $params,
                PaymentErrorCode::HASH_FAILED
            );

            return (new PaymentTransferObject(
                'callback',
                PaymentTransferObject::FAILED,
                'خطا در روند پرداخت',
                $redirectUrl,
                'GET',
                ['status' => PaymentTransferObject::FAILED],
                $payment->source_device
            ));
        }

        if ($this->checkConflictPrice($payment)) {
            $this->updatePayment(
                $payment,
                PaymentStatus::UNPAID,
                null,
                $params,
                PaymentErrorCode::PRICE_FAILED
            );

            return new PaymentTransferObject(
                'callback',
                PaymentTransferObject::FAILED,
                'سبد خرید ویرایش شده است. لطفا مجددا پرداخت کنید.',
                $redirectUrl,
                'GET',
                ['status' => PaymentTransferObject::FAILED],
                $payment->source_device
            );
        }

        $gateway = $payment->gateway;
        $user = $payment->cart->user;

        DB::beginTransaction();
        try {
            $receipt = PaymentFacade::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->amount($payment->amount)
                ->transactionId($payment->transaction_id)
                ->verify();

            $this->updatePayment(
                $payment,
                PaymentStatus::PAID,
                $receipt->getReferenceId(),
                $params
            );

            event(new PaymentPaid($payment, $user));

            $status = PaymentTransferObject::SUCCESS;
            $message = 'پرداخت با موفقیت انجام شد.';

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            $status = PaymentTransferObject::FAILED;
            $message = $e instanceof InvalidPaymentException ? $e->getMessage() : 'مشکلی رخ داده است چناچه مبلغ از حسابتان کسر شده با پشتیبانی تماس بگیرید.';

            $this->updatePayment(
                $payment,
                PaymentStatus::UNPAID,
                null,
                $params,
                PaymentErrorCode::VERIFY_FAILED,
                $message
            );

            event(new PaymentFailed($payment, $user));

            $this->updateCart($payment->cart, CartStatus::FAILED);
        }

        event(new SalesFlowCompleted($payment->cart, $user));

        return (new PaymentTransferObject(
            'callback',
            $status,
            $message,
            $redirectUrl,
            'GET',
            ['status' => $status],
            $payment->source_device
        ));
    }

    public function makeHash(Payment $payment): string
    {
        return md5($payment->id.$payment->cart->user_id.$payment->amount.config('payment.payment_salt'));
    }

    private function checkHash(Payment $payment, string $hash): string
    {
        return hash_equals($this->makeHash($payment), $hash);
    }

    private function updateCart(Cart $cart, CartStatus $status): void
    {
        if ($cart->status->isLocked()) {
            $status === CartStatus::PAID ? CartException::cartCannotBePaid() : CartException::cartCannotBeFailed();
        }

        $cart->update(['status' => $status]);
    }

    private function createPayment(Cart $cart, Gateway $gateway, string $ip, ?string $redirectUrl): Payment
    {
        return Payment::updateOrCreate([
            'cart_id' => $cart->id,
            'gateway_id' => $gateway->id,
            'amount' => $cart->final_price,
            'status' => PaymentStatus::UNPAID->value,
        ], [
            'ip' => $ip,
            'redirect_url' => $redirectUrl,
            'source_device' => RequestUserAgent::isMobile() ? PaymentSourceDevice::APP : PaymentSourceDevice::WEB
        ]);
    }

    private function updatePayment(
        Payment $payment,
        PaymentStatus $status,
        string $refId = null,
        array $params = [],
        PaymentErrorCode $errorCode = null,
        string $errorMessage = null
    ): Payment {
        $payment->ref_id = $refId;
        $payment->params = $params;
        $payment->error_message = $errorMessage ?? $errorCode?->toPersian();
        $payment->error_code = $errorCode;
        if ($payment->status->isPaid() && PaymentStatus::PAID === $status) {
            PaymentException::paymentCannotBePaid();
        }
        $payment->verified_at = PaymentStatus::PAID === $status ? now() : null;
        $payment->status = $status;
        $payment->save();

        return $payment;
    }

    private function getRedirectUrl(Payment $payment): string
    {
        return str_replace('###payment_id###', $payment->id, $payment->redirect_url);
    }

    private function checkConflictPrice(Payment $payment): bool
    {
        return $payment->amount !== $payment->cart->final_price;
    }
}
