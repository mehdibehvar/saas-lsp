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

namespace App\Modules\SalesFlow\Payment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Cart\Utilities\CartInitiator;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Http\Filters\PaymentFilter;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowManager;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use App\Modules\SalesFlow\Payment\Validators\DirectPaymentValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

class PaymentController
{
    public function list(Request $request)
    {
        $payments = (new PaymentFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view('modules.salesflow.payment.list', compact('payments'));
    }

    // TODO: use pay flow manager
    public function directRequest(Request $request)
    {
        $validator = DirectPaymentValidator::fromRequest($request->all());
        if ($validator->hasErrors() || $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $ip      = $request->ip();
        $backUrl = $request->has('backUrl') ? $request->get('backUrl') : $request->header('referer');
        Cookie::queue('payment_back_url', $backUrl, 60 * 24);
        $user   = UserService::user();
        $entity = EntitiesMap::getEntity($request->get('entity_type'), $request->get('entity_id'));

        $response = Gate::inspect('directPay', [PaymentModel::class, $entity]);
        if ($response->denied()) {
            return redirect()->back()->withErrors($response->message());
        }

        $cart     = CartInitiator::init($user, $ip);
        $cartItem = CartItem::newItem($cart, $entity);
        event(new AddedItemToCart($cart, $cartItem, $user));
        $cart->pending()->save();

        $gateway = Gateway::getCurrent($request->get('gateway'));

        /** @var PaymentModel $payment */
        $payment = PaymentModel::init($cart, $gateway, $request->ip());

        if (0 === $payment->amount) {
            $payment->verifyPayment()->paid()->save();

            event(new PaymentPaid($payment, $user));
            event(new SalesFlowCompleted($payment->cart, $user));

            return JsonResponse::success('پرداخت با موفقیت انجام شد.');
        }

        $callback = static function ($driver, $transactionId) use ($payment): void {
            $payment->transaction_id = $transactionId;
            $payment->save();
        };

        $callbackUrl = route('salesflow.payment.directResponse', $payment->getKey());

        try {
            return Payment::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->callbackUrl($callbackUrl)
                ->purchase((new Invoice())->amount($payment->amount), $callback)
                ->pay()->render()
            ;
        } catch (\Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));

            return WebResponse::redirectBack(501)->withErrors('مشکل رخ داده است، لطفا مجددا تلاش کنید.');
        }
    }

    // TODO: use pay flow manager
    public function directResponse(Request $request, PaymentModel $payment)
    {
        $user    = UserService::user();
        $gateway = $payment->gateway;
        $backUrl = Cookie::get('payment_back_url');
        Cookie::forget('payment_back_url');
        $entity = $payment->cart->items->first()->entity;

        try {
            $receipt = Payment::via($gateway->driver)
                ->config($gateway->auth_info->data)
                ->amount($payment->amount)
                ->transactionId($payment->transaction_id)
                ->verify()
            ;

            $payment->ref_id    = $receipt->getReferenceId();
            $payment->authority = $request->get('Authority');
            $payment->verifyPayment()->paid()->save();

            event(new PaymentPaid($payment, $user));
        } catch (\Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));

            $payment->addErrorMessage($e->getMessage())
                ->failed()
                ->save()
            ;
            event(new PaymentFailed($payment, $user));

            $errorMessage = $e instanceof InvalidPaymentException ? $e->getMessage()
                : 'مشکلی رخ داده است چناچه مبلغ از حسابتان کسر شده با پشتیبانی تماس بگیرید.';

            return WebResponse::view(
                'modules.salesflow.payment.failed',
                [
                    'message'    => $errorMessage,
                    'entityType' => $entity->getMorphClass(),
                    'entityId'   => $entity->id,
                    'backUrl'    => $backUrl,
                ]
            );
        }

        event(new SalesFlowCompleted($payment->cart, $user));

        return WebResponse::view(
            'modules.salesflow.payment.success',
            [
                'message'    => 'پرداخت با موفقیت انجام شد.',
                'entityType' => $entity->getMorphClass(),
                'entityId'   => $entity->id,
                'backUrl'    => $backUrl,
            ]
        );
    }

    public function redirect(PaymentModel $payment, Request $request): View
    {
        $data = (new PayFlowManager($payment, new PayHasher()))
            ->pay($request->get('hash'))
        ;

        return WebResponse::view('redirect', $data->toArray());
    }

    public function callback(PaymentModel $payment, Request $request): View
    {
        $data = (new PayFlowManager($payment, new PayHasher()))
            ->verify($request->get('hash'), $request->except('hash'))
        ;

        return WebResponse::view('redirect', $data->toArray());
    }
}
