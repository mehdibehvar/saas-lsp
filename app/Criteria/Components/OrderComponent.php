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

namespace App\Criteria\Components;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\RepositoryInterface;

class OrderComponent implements CriteriaComponentInterface
{
    public function __construct(
        private string $orderBy,
        private string $sortedBy,
    ) {
    }

    public function execute(Builder|Model $model, RepositoryInterface $repository): Builder|Model
    {
        if (empty($this->orderBy)) {
            return $model;
        }
        $orderBySplit = array_filter(explode(';', $this->orderBy));

        if (\count($orderBySplit) <= 1) {
            return $this->parserFieldsOrderBy($model, $orderBySplit[0], $this->sortedBy, 1);
        }

        $sortedBySplit = explode(';', $this->sortedBy);
        foreach ($orderBySplit as $orderBySplitItemKey => $orderBySplitItem) {
            $this->sortedBy = $sortedBySplit[$orderBySplitItemKey] ?? $sortedBySplit[0];
            $model          = $this->parserFieldsOrderBy($model, $orderBySplitItem, $this->sortedBy, $orderBySplitItemKey + 1);
        }

        return $model;
    }

    protected function parserFieldsOrderBy(Builder|Model $model, string $orderBy, string $sortedBy, int $index)
    {
        $split = explode('|', $orderBy);
        if (\count($split) <= 1) {
            return $model->orderBy($orderBy, $sortedBy);
        }

        $table      = $model->getModel()->getTable();
        $relation   = $split[0];
        $sortColumn = $split[1];
        $localKey   = $model->getModel()->getQualifiedKeyName();

        if (! method_exists($model->getModel(), $relation)) {
            throw new \Exception("current model doesn't have {$relation} relation.");
        }

        $relatedModel = $model->getModel()->{$relation}()->getRelated();
        $foreignTable = $relatedModel->getTable();
        $alisForeignTable = $foreignTable.$index;
        $foreignKey = $relatedModel->getKeyName();

        return $model
            ->leftJoin($foreignTable.' as '.$alisForeignTable, $localKey, '=', $alisForeignTable.'.'.$foreignKey)
            ->orderBy($alisForeignTable.'.'.$sortColumn, $sortedBy)
            ->addSelect($table . '.*')
        ;
    }
}
