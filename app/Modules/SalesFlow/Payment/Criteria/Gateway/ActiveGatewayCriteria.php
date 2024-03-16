<?php

namespace App\Modules\SalesFlow\Payment\Criteria\Gateway;

use App\Models\BaseModel;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class ActiveGatewayCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param BaseModel $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model->where('is_active', '=', true);
    }
}
