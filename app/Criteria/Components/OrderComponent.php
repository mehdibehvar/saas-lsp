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
            return $this->parserFieldsOrderBy($model, $orderBySplit[0], $sortedBy, 1);
        }

        /*
         *
         * select count(*) as aggregate from `salesflow_carts` left join `salesflow_payments` as `salesflow_payments1` on `salesflow_carts`.`id` = `salesflow_payments`.`id` where (exists (select * from `salesflow_payments` where `salesflow_carts`.`id` = `salesflow_payments`.`cart_id` and `salesflow_payments`.`due_date` > 2024-12-21 18:15:59)) and `salesflow_carts`.`deleted_at` is null
         * */
        $sortedBySplit = explode(';', $sortedBy);
        foreach ($orderBySplit as $orderBySplitItemKey => $orderBySplitItem) {
            $sortedBy = $sortedBySplit[$orderBySplitItemKey] ?? $sortedBySplit[0];
            $model    = $this->parserFieldsOrderBy($model, $orderBySplitItem, $sortedBy, $orderBySplitItemKey + 1);
        }

        return $model;
    }

    protected function parserFieldsOrderBy(Builder|Model $model, string $orderBy, string $sortedBy, int $index)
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
        $localKey = $model->getModel()->getQualifiedKeyName();

        if (method_exists($model->getModel(), $sortTable)) {
            $relatedModel =$model->getModel()->{$sortTable}()->getRelated();
            $foreignTable = $relatedModel->getTable();
            $alisForeignTable = $foreignTable.$index;
            $foreignKey = $relatedModel->getKeyName();
        }

        return $model
            ->leftJoin($foreignTable.' as '.$alisForeignTable, $localKey, '=', $alisForeignTable.'.'.$foreignKey)
            ->orderBy($alisForeignTable.'.'.$sortColumn, $sortedBy)
            ->addSelect($table . '.*')
        ;
    }
}
