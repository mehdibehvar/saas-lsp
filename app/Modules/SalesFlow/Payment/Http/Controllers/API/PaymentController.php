<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Exceptions\InvoiceNotFoundException;
use Shetabit\Multipay\Exceptions\PurchaseFailedException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

class PaymentController
{
    public function payRequest(Cart $cart, Request $request)
    {
        $user = UserService::user();
        $cart->pending()->save();
        $gateway = Gateway::getCurrent($request->get('gateway'));
        /* @var PaymentModel $payment */
        $payment = PaymentModel::init($cart, $gateway, $request->ip());
        $callbackUrl = $request->get('callbackUrl');

        if (0 === $payment->amount) {
            $payment->verified_at = now();
            $payment->paid()->save();

            event(new PaymentPaid($payment, $user));
            event(new SalesFlowCompleted($payment->cart, $user));

            return JsonResponse::success(
                'درحال ثبت نام شما در دوره هستیم ...',
                [
                    'method' => 'get',
                    'action' => str_replace('response/###payment_id###', 'succeed', $callbackUrl),
                    'inputs' => ['message' => 'ثبت نام شما انجام شد.']
                ]
            );
        }

        $callback = function ($driver, $transactionId) use ($payment) {
            $payment->transaction_id = $transactionId;
            $payment->save();
        };
        $callbackUrl = str_replace('###payment_id###', $payment->id, $callbackUrl);

        try {
            $response = Payment::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->callbackUrl($callbackUrl)
                ->purchase((new Invoice)->amount($payment->amount), $callback)
                ->pay()->jsonSerialize();

            return JsonResponse::success('در حال انتقال به درگاه پرداخت...', $response);
        } catch (PurchaseFailedException|Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));
            $errorMessage = $e instanceof PurchaseFailedException ? $e->getMessage()
                : 'مشکل رخ داده است، لطفا مجددا تلاش کنید.';

            return JsonResponse::unprocessableEntity($errorMessage);
        }
    }

    public function payResponse(PaymentModel $payment, Request $request)
    {
        $user = UserService::user();
        $gateway = $payment->gateway;

        DB::beginTransaction();
        try {
            $receipt = Payment::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->amount($payment->amount)
                ->transactionId($payment->transaction_id)
                ->verify();

            $payment->ref_id = $receipt->getReferenceId();
            $payment->authority = $request->get('Authority');
            $payment->verified_at = now();
            $payment->paid()->save();

            event(new PaymentPaid($payment, $user));

        } catch (InvalidPaymentException|InvoiceNotFoundException|PaymentException|CartException|Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));

            $payment->error_message = $e->getMessage();
            event(new PaymentFailed($payment, $user));
            $payment->cart->failed()->save();
            $errorMessage = $e instanceof InvalidPaymentException ? $e->getMessage()
                : 'مشکلی رخ داده است چناچه مبلغ از حسابتان کسر شده با پشتیبانی تماس بگیرید.';

            return JsonResponse::unprocessableEntity($errorMessage, ['cart' => $payment->cart_id]);
        }
        DB::commit();

        event(new SalesFlowCompleted($payment->cart, $user));

        return JsonResponse::success('پرداخت با موفقیت انجام شد.');
    }
}
