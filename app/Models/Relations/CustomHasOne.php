<?php

namespace App\Models\Relations;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class CustomHasOne extends Relation
{
    protected $query;

    protected $parent;

    public function __construct(
        Builder $query,
        Model $parent,
        private Closure $baseConstraints,
        private string $foreignKey,
        private string $localKey
    )
    {
        parent::__construct($query, $parent);
    }

    public function addConstraints()
    {
        call_user_func($this->baseConstraints, $this);
    }

    public function addEagerConstraints(array $models)
    {
        $ids = collect($models)->pluck($this->localKey)->toArray();

        $this->query->whereIn($this->related->getTable().'.'.$this->localKey, $ids);

        return $models;
    }

    public function initRelation(array $models, $relation)
    {
        foreach ($models as $model) {
            $model->setRelation(
                $relation,
                $this->related->newCollection()->first()
            );
        }

        return $models;
    }

    public function match(array $models, Collection $results, $relation)
    {
        if ($results->isEmpty()) {
            return $models;
        }

        foreach ($models as $model) {
            $model->setRelation(
                $relation,
                $results->where($this->localKey, data_get($model->toArray(), $this->foreignKey, []))->first()
            );
        }

        return $models;
    }

    public function getResults()
    {
        return $this->query->first();
    }
}
