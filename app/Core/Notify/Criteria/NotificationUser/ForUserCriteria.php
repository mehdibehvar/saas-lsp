<?php

namespace App\Core\Notify\Criteria\NotificationUser;

use Illuminate\Support\Facades\Auth;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class ForUserCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param string $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model->where('user_id', '=', Auth::id());
    }
}
