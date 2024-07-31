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

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Http\Filters\PaymentFilter;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayRequestHandler;
use App\Modules\SalesFlow\Payment\Services\PayFlow\VerifyRequestHandler;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController
{
    public function list(Request $request)
    {
        $payments = (new PaymentFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.salesflow.payment.list',
            compact('payments')
        );
    }

    public function pay(PaymentModel $payment, Request $request): View
    {
        $data = resolve(PayRequestHandler::class, compact('payment'))
            ->pay($request->get('hash') ?? '')
        ;

        return WebResponse::view('redirect', $data->toArray());
    }

    public function verify(PaymentModel $payment, Request $request): View
    {
        $data = resolve(VerifyRequestHandler::class, compact('payment'))
            ->verify($request->get('hash'), $request->except('hash'))
        ;

        return WebResponse::view('redirect', $data->toArray());
    }
}
