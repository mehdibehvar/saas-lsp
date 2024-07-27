<?php

declare(strict_types=1);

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

namespace App\Criteria;

use App\Transformers\BaseTransformer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Prettus\Repository\Contracts\RepositoryInterface;

class RequestCriteria extends \Prettus\Repository\Criteria\RequestCriteria
{
    public function __construct(
        public BaseTransformer $transformer,
        Request $request
    ) {
        parent::__construct($request);
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $defaultIncludes = $this->transformer->getDefaultIncludes();
        $includes = explode(',', $this->request->get('includes', ''));
        $excludes = explode(',', $this->request->get('excludes', ''));
        $includes = array_unique(array_merge($defaultIncludes, $includes));

        $withItems = collect(array_diff($includes, $excludes))->map(static function ($i) {
            return Str::camel($i);
        })->filter()->values()->toArray();

        $defaultWithsCount = $this->transformer->getDefaultWithCounts();
        $withsCount = explode(',', $this->request->get('withCount', ''));
        $withsCount = array_filter(array_unique(array_merge($defaultWithsCount, $withsCount)));
        $this->request->query->set('withCount', '');

        $model = $repository->withCount($withsCount)->with($withItems)->getModel();

        return $this->dynamicCondition($model, $repository);
    }

    private function dynamicCondition($model, $repository)
    {
        $fieldsSearchable = $repository->getFieldsSearchable();
        $search = $this->request->get(config('repository.criteria.params.search', 'search'), null);
        $searchFields = $this->request->get(config('repository.criteria.params.searchFields', 'searchFields'), null);
        $filter = $this->request->get(config('repository.criteria.params.filter', 'filter'), null);
        $orderBy = $this->request->get(config('repository.criteria.params.orderBy', 'orderBy'), null);
        $sortedBy = $this->request->get(config('repository.criteria.params.sortedBy', 'sortedBy'), 'asc');
        $with = $this->request->get(config('repository.criteria.params.with', 'with'), null);
        $withCount = $this->request->get(config('repository.criteria.params.withCount', 'withCount'), null);
        $searchJoin = $this->request->get(config('repository.criteria.params.searchJoin', 'searchJoin'), null);
        $sortedBy = ! empty($sortedBy) ? $sortedBy : 'asc';

        if ($search && is_array($fieldsSearchable) && count($fieldsSearchable)) {

            $searchFields = is_array($searchFields) || is_null($searchFields) ? $searchFields : explode(';', $searchFields);
            $isFirstField = true;
            $searchData = $this->parserSearchData($search);
            $fields = $this->parserFieldsSearch($fieldsSearchable, $searchFields, array_keys($searchData));
            $search = $this->parserSearchValue($search);
            $modelForceAndWhere = $searchJoin && strtolower($searchJoin) === 'and';

            $model = $model->where(function ($query) use ($fields, $search, $searchData, $isFirstField, $modelForceAndWhere) {
                /** @var Builder $query */

                foreach ($fields as $field => $condition) {

                    if (is_numeric($field)) {
                        $field = $condition;
                        $condition = "=";
                    }

                    $value = null;

                    $condition = trim(strtolower($condition));

                    if (isset($searchData[$field])) {
                        $value = ($condition == "like" || $condition == "ilike") ? "%{$searchData[$field]}%" : $searchData[$field];
                    } else {
                        if (! is_null($search) && ! in_array($condition, ['in', 'between'])) {
                            dump($search, $field, $condition, ! is_null($search) , ! in_array($condition, ['in', 'between']));
                            $value = ($condition == "like" || $condition == "ilike") ? "%{$search}%" : $search;
                        }
                    }

                    $relation = null;
                    if (stripos($field, '.')) {
                        $explode = explode('.', $field);
                        $field = array_pop($explode);
                        $relation = implode('.', $explode);
                    }
                    $not = false;
                    if (str_starts_with($condition, 'not_')) {
                        $not = true;
                        $condition = str_replace('not_', '', $condition);
                    }
                    if ($condition === 'in' && $value) {
                        $value = explode(',', $value);
                        if (trim($value[0]) === "" || $field == $value[0]) {
                            $value = null;
                        }
                    }
                    if ($condition === 'between' && $value) {
                        $value = explode(',', $value);
                        if (count($value) < 2) {
                            $value = null;
                        }
                    }

                    if (! is_null($value)) {
                        if ($isFirstField || $modelForceAndWhere) {
                            if (! is_null($relation)) {
                                $query->whereHas($relation, function ($query) use ($field, $condition, $value, $not) {
                                    $this->callableWhere($query, $field, $condition, $value, $not);
                                });
                            } else {
                                $this->callableWhere($query, $field, $condition, $value, $not);
                            }
                            $isFirstField = false;
                        } else {
                            if (! is_null($relation)) {
                                $query->orWhereHas($relation, function ($query) use ($field, $condition, $value, $not) {
                                    $this->callableWhere($query, $field, $condition, $value, $not);
                                });
                            } else {
                                $this->callableWhere($query, $field, $condition, $value, $not, true);
                            }
                        }
                    }
                }
            });
        }

        if (isset($orderBy) && ! empty($orderBy)) {
            $orderBySplit = explode(';', $orderBy);
            if (count($orderBySplit) > 1) {
                $sortedBySplit = explode(';', $sortedBy);
                foreach ($orderBySplit as $orderBySplitItemKey => $orderBySplitItem) {
                    $sortedBy = isset($sortedBySplit[$orderBySplitItemKey]) ? $sortedBySplit[$orderBySplitItemKey] : $sortedBySplit[0];
                    $model = $this->parserFieldsOrderBy($model, $orderBySplitItem, $sortedBy);
                }
            } else {
                $model = $this->parserFieldsOrderBy($model, $orderBySplit[0], $sortedBy);
            }
        }

        if (isset($filter) && ! empty($filter)) {
            if (is_string($filter)) {
                $filter = explode(';', $filter);
            }

            $model = $model->select($filter);
        }

        if ($with) {
            $with = explode(';', $with);
            $model = $model->with($with);
        }

        if ($withCount) {
            $withCount = explode(';', $withCount);
            $model = $model->withCount($withCount);
        }

        return $model;
    }

    protected function parserFieldsSearch(array $fields = [], array $searchFields = null, array $dataKeys = null): array
    {
        if (! is_null($searchFields) && count($searchFields)) {
            $acceptedConditions = config('repository.criteria.acceptedConditions', [
                '=',
                'like'
            ]);
            $originalFields = $fields;
            $fields = [];

            foreach ($searchFields as $index => $field) {
                $field_parts = explode(':', $field);

                $temporaryCondition = $originalFields[$field_parts[0]] ?? false;

                if ($temporaryCondition && count($field_parts) == 2) {
                    if (in_array($field_parts[1], $acceptedConditions)) {
                        unset($originalFields[$temporaryCondition]);
                        $field = $field_parts[0];
                        $condition = $field_parts[1];
                        if (str_starts_with($condition, 'not') && $temporaryCondition !== $condition) {
                            throw new \Exception("repository dont support $condition operator");
                        }
                        $originalFields[$field] = $condition;
                        $searchFields[$index] = $field;
                    }
                }
            }

            if (! is_null($dataKeys) && count($dataKeys)) {
                $searchFields = array_unique(array_merge($dataKeys, $searchFields));
            }

            foreach ($originalFields as $field => $condition) {
                if (is_numeric($field)) {
                    $field = $condition;
                    $condition = "=";
                }
                if (in_array($field, $searchFields)) {
                    $fields[$field] = $condition;
                }
            }

            if (count($fields) == 0) {
                throw new \Exception(trans('repository::criteria.fields_not_accepted', ['field' => implode(',', $searchFields)]));
            }

        }

        return $fields;
    }

    protected function callableWhere(Builder $query, mixed $field, mixed $condition, mixed $value, bool $not = false, bool $or = false)
    {
        $modelTableName = $query->getModel()->getTable();

        $method = 'where';
        if ($or) {
            $method = 'whereNot';
        }
        if ($not) {
            $method .= 'Not';
        }
        if ($condition === 'in') {
            $query->{$method.'In'}($modelTableName.'.'.$field, $value);
        } elseif ($condition === 'between') {
            $query->{$method.'Between'}($modelTableName.'.'.$field, $value);
        } else {
            $query->{$method}($modelTableName.'.'.$field, $condition, $value);
        }
    }
}
