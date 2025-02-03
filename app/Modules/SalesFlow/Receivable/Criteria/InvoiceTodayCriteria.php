<?php

namespace App\Modules\SalesFlow\Receivable\Criteria;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class InvoiceTodayCriteria implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        $cart = new Cart();
        $payment = new Payment();

        return $model
            ->whereIn($cart->qualifyColumn('type'), [CartType::PROFORMA, CartType::INVOICE])
            ->whereHas('payments', function ($query) use ($payment) {
                $query->whereBetween(
                    $payment->qualifyColumn('due_date'),
                    [
                        now()->startOfDay(),
                        now()->endOfDay()
                    ]
                );
            })
        ;
    }
}
