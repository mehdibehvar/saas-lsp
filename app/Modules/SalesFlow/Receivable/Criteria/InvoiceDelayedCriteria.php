<?php

namespace App\Modules\SalesFlow\Receivable\Criteria;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class InvoiceDelayedCriteria implements CriteriaInterface
{

    public function apply($model, RepositoryInterface $repository)
    {
        $cart = new Cart();
        $payment = new Payment();

        return $model
            ->whereIn($cart->qualifyColumn('type'), [CartType::PROFORMA, CartType::INVOICE])
            ->where($cart->qualifyColumn('status'), '!=', CartStatus::CANCELED)
            ->whereHas('payments', function ($query) use ($payment) {
                $query
                    ->where($payment->qualifyColumn('status'), '=', PaymentStatus::UNPAID)
                    ->where($payment->qualifyColumn('due_date'), '<', now()->startOfDay());
            })
        ;
    }
}
