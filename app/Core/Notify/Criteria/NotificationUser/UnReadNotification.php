<?php

namespace App\Core\Notify\Criteria\NotificationUser;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class UnReadNotification implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param string $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model->whereNull('read_at');
    }
}
