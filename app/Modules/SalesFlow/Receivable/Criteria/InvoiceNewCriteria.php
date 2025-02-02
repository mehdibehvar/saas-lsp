<?php

namespace App\Modules\SalesFlow\Receivable\Criteria;

use App\Modules\SalesFlow\Cart\Enums\CartType;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class InvoiceNewCriteria implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->whereIn('type', [CartType::PROFORMA, CartType::INVOICE])
            ->where('created_at', '>', now()->subDay())
        ;
    }
}
