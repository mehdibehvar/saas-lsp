<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\CartFailed;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;
use App\Modules\SalesFlow\Payment\Exceptions\Technical\GatewayException;
use App\Modules\SalesFlow\Payment\Http\Filters\PaymentFilter;
use Exception;
use Illuminate\Http\Request;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

class PaymentController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $payments = (new PaymentFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($pageSize);

        return WebResponse::appView('modules.salesflow.payment.list', compact('payments'));
    }

    public function payRequest(Cart $cart, Request $request)
    {
        if ($cart->status->is(CartStatus::CANCELED) || $cart->status->is(CartStatus::EXPIRED)
            || $cart->status->is(CartStatus::PAID)) {
            PaymentException::notPossiblePayThisCart();
        }

        $cart->status = CartStatus::PENDING;
        $cart->save();

        $gateway = Gateway::getCurrent($request->get('gateway'));

        $payment = new PaymentModel;
        $payment->cart_id = $cart->getKey();
        $payment->gateway_id = $gateway->getKey();
        $payment->amount = $cart->final_price;
        $payment->status = PaymentStatus::UNPAID;
        $payment->ip = $request->ip();
        $payment->save();

        $callback = function ($driver, $transactionId) use ($payment) {
            $payment->transaction_id = $transactionId;
            $payment->save();
        };

        try {
            return Payment::via($gateway->driver)
                ->config($gateway->auth_info)
                ->callbackUrl(route('salesflow.payment.response', $payment->id))
                ->purchase((new Invoice)->amount($payment->amount), $callback)
                ->pay()->render();
        }catch (Exception $e) {
            GatewayException::communicationFailed();
        }
    }

    public function payResponse(PaymentModel $payment, Request $request)
    {
        $user = UserService::user();
        $gateway = $payment->gateway;
        try {
            $receipt = Payment::via($gateway->driver)
                ->config($gateway->auth_info)
                ->amount($payment->amount)
                ->transactionId($payment->transaction_id)
                ->verify();
        } catch (InvalidPaymentException $exception) {
            $payment->error_message = $exception->getMessage();
            event(new PaymentFailed($payment, $user));

            $payment->cart->status = CartStatus::FAILED;
            $payment->cart->save();
            event(new CartFailed($payment->cart, $user));

            return WebResponse::redirectFailed('salesflow.cart.list', $exception->getMessage());
        }

        $payment->ref_id = $receipt->getReferenceId();
        $payment->authority = $request->get('Authority');
        $payment->status = PaymentStatus::PAID;
        $payment->save();
        event(new PaymentPaid($payment, $user));

        $payment->cart->status = CartStatus::PAID;
        $payment->cart->save();
        event(new CartPaid($payment->cart, $user));

        return WebResponse::redirectSuccess('salesflow.cart.list', 'پرداخت با موفقیت انجام شد.');
    }
}
