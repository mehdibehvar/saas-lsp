<?php

namespace App\Core\Notify\Criteria\Notification;

use App\Core\Notify\Enums\NotificationType;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class InAppTypeCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param string $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model->whereRelation('notification', 'type', '=', NotificationType::INAPP);
    }
}
