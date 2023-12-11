<?php

namespace App\Core\Notify\Criteria\NotificationUser;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class RetryableNotificationUserCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param Model $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model->whereRelation('notification', 'last_try_time', '>=', Carbon::now());
    }
}
