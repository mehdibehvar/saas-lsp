<?php

namespace App\Modules\Marketing\BannerPosition\Criterias;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;
use Illuminate\Http\Request;

class CurrentlyDisplayableBannerCriteria implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->where('is_active', true)
            ->where(function ($query) use ($model) {
                $query->where(
                    'starts_at',
                    '<=',
                    now()
                );
            })
            ->where(function ($query) use ($model) {
                $query->whereNull('ends_at')
                    ->orWhere(
                        'ends_at',
                        '>=',
                        now()
                    );
            });
    }
}