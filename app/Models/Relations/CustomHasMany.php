<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Models\Relations;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class CustomHasMany extends Relation
{
    public function __construct(
        Builder $query,
        Model $parent,
        private \Closure $baseConstraints,
        private string $foreignKey,
        private string $localKey
    ) {
        parent::__construct($query, $parent);
    }

    public function addConstraints(): void
    {
        \call_user_func($this->baseConstraints, $this);
    }

    public function addEagerConstraints(array $models)
    {
        $ids = collect($models)->pluck($this->localKey)->toArray();

        $this->query->whereIn($this->related->getTable() . '.' . $this->localKey, $ids);

        return $models;
    }

    public function initRelation(array $models, $relation)
    {
        foreach ($models as $model) {
            $model->setRelation(
                $relation,
                $this->related->newCollection()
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
                $results->whereIn($this->localKey, data_get($model->toArray(), $this->foreignKey, []))
            );
        }

        return $models;
    }

    public function getResults()
    {
        return $this->get();
    }

    public function getForeignKeyName(): string
    {
        return $this->foreignKey;
    }
}
