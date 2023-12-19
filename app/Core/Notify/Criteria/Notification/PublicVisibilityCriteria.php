<?php

namespace App\Core\Notify\Criteria\Notification;

use Illuminate\Database\Eloquent\Builder;
use App\Core\Notify\Enums\NotificationVisibility;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class PublicVisibilityCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param Builder $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model->whereRelation('notification', 'visibility', NotificationVisibility::PUBLIC->value);
    }
}
