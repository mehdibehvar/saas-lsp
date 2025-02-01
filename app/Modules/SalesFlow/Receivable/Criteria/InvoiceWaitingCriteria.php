<?php

namespace App\Modules\SalesFlow\Receivable\Criteria;

use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class InvoiceWaitingCriteria implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->where('type', CartType::PROFORMA)
            ->where('status', CartStatus::DRAFT)
        ;
    }
}
