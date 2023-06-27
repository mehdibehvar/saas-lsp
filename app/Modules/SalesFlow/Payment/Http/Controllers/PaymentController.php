<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\SalesFlow\Payment\Http\Filters\PaymentFilter;
use Illuminate\Http\Request;

class PaymentController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $payments = (new PaymentFilter)
            ->search($request->get('s'))
            ->orderBy('created_at')
            ->paginate($pageSize);

        return WebResponse::view('modules.salesflow.payment.list', compact('payments'));
    }
}
