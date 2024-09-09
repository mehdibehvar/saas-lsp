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

use App\Transformers\BaseTransformer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Prettus\Repository\Contracts\RepositoryInterface;

class OrderComponent implements CriteriaComponentInterface
{
    public function __construct(
        private BaseTransformer $transformer,
        private Request $request
    ) {
    }

    public function execute(Builder|Model $model, RepositoryInterface $repository): Builder|Model
    {
        $orderBy  = $this->request->get(config('repository.criteria.params.orderBy', 'orderBy'));
        $sortedBy = $this->request->get(config('repository.criteria.params.sortedBy', 'sortedBy')) ?? 'asc';

        if (empty($orderBy)) {
            return $model;
        }
        $orderBySplit = explode(';', $orderBy);
        if (\count($orderBySplit) <= 1) {
            $this->parserFieldsOrderBy($model, $orderBySplit[0], $sortedBy);
        }

        $sortedBySplit = explode(';', $sortedBy);
        foreach ($orderBySplit as $orderBySplitItemKey => $orderBySplitItem) {
            $sortedBy = $sortedBySplit[$orderBySplitItemKey] ?? $sortedBySplit[0];
            $model    = $this->parserFieldsOrderBy($model, $orderBySplitItem, $sortedBy);
        }

        return $model;
    }

    protected function parserFieldsOrderBy(Builder|Model $model, string $orderBy, string $sortedBy)
    {
        $split = explode('|', $orderBy);
        if (\count($split) <= 1) {
            return $model->orderBy($orderBy, $sortedBy);
        }
        /*
         * ex.
         * products|description -> join products on current_table.product_id = products.id order by description
         *
         * products:custom_id|products.description -> join products on current_table.custom_id = products.id order
         * by products.description (in case both tables have same column name)
         */
        $table      = $model->getModel()->getTable();
        $sortTable  = $split[0];
        $sortColumn = $split[1];

        $split    = explode(':', $sortTable);
        $localKey = '.id';

        /*
             * If you do not define which column to use as a joining column on current table, it will
             * use a singular of a join table appended with _id
             *
             * ex.
             * products -> product_id
             */
        $prefix  = str($sortTable)->singular()->value();
        $keyName = $table . '.' . $prefix . '_id';

        if (\count($split) > 1) {
            $sortTable = $split[0];

            $commaExp = explode(',', $split[1]);
            $keyName  = $table . '.' . $split[1];
            if (\count($commaExp) > 1) {
                $keyName  = $table . '.' . $commaExp[0];
                $localKey = '.' . $commaExp[1];
            }
        }

        return $model
            ->leftJoin($sortTable, $keyName, '=', $sortTable . $localKey)
            ->orderBy($sortColumn, $sortedBy)
            ->addSelect($table . '.*')
        ;
    }
}
