<?php

namespace App\Core\Term\Criteria;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class ShopParentCategoryCriteria implements CriteriaInterface
{

    public function apply($model, RepositoryInterface $repository)
    {
        return $model->where([
            'type' => 'category',
            'module' => 'shop',
            'parent_id' => null,
        ]);
    }
}
