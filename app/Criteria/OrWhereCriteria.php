<?php

namespace App\Criteria;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class OrWhereCriteria implements CriteriaInterface
{
    public function __construct(private string $column, private mixed $value, private string $operator = '=')
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model->orWhere($this->column, $this->operator, $this->value);
    }
}
