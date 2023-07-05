<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Events\CartFailed;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;
use Exception;
use Illuminate\Http\Request;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

class PaymentController
{
    public function payRequest(Cart $cart, Request $request)
    {
        try {
            $cart->pending()->save();
        } catch (CartException $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        $gateway = Gateway::getCurrent($request->get('gateway'));
        $payment = PaymentModel::init($cart, $gateway, $request->ip());

        $callback = function ($driver, $transactionId) use ($payment) {
            $payment->transaction_id = $transactionId;
            $payment->save();
        };

        $callbackUrl = $request->get('callbackUrl');
        $callbackUrl = str_replace('###payment_id###', $payment->id, $callbackUrl);

        try {
            $response = Payment::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->callbackUrl($callbackUrl)
                ->purchase((new Invoice)->amount($payment->amount), $callback)
                ->pay()->render();

            return JsonResponse::success('', ['html' => $response]);
        } catch (Exception $e) {
            return JsonResponse::unprocessableEntity('مشکل رخ داده است، لطفا مجددا تلاش کنید.');
        }
    }

    public function payResponse(PaymentModel $payment, Request $request)
    {
        $user = UserService::user();
        $gateway = $payment->gateway;
        try {
            $receipt = Payment::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->amount($payment->amount)
                ->transactionId($payment->transaction_id)
                ->verify();
        } catch (InvalidPaymentException $exception) {
            $payment->error_message = $exception->getMessage();
            event(new PaymentFailed($payment, $user));

            try {
                $payment->cart->failed()->save();
                event(new CartFailed($payment->cart, $user));
            } catch (CartException $e) {
            }

            return JsonResponse::unprocessableEntity($exception->getMessage(), ['cart' => $payment->cart_id]);
        }

        $payment->ref_id = $receipt->getReferenceId();
        $payment->authority = $request->get('Authority');
        $payment->verified_at = now();
        try {
            $payment->paid()->save();
        } catch (PaymentException $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }
        event(new PaymentPaid($payment, $user));

        return JsonResponse::success('پرداخت با موفقیت انجام شد.');
    }
}
