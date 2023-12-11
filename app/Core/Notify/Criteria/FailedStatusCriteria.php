<?php

namespace App\Core\Notify\Criteria;

use App\Core\Notify\Enums\NotificationStatus;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class FailedStatusCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param string $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model->where('status', '=', NotificationStatus::FAILED->value);
    }
}
