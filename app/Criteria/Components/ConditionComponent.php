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

namespace App\Criteria\Components;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Prettus\Repository\Contracts\RepositoryInterface;

class ConditionComponent implements CriteriaComponentInterface
{
    public function __construct(
        private Request $request
    ) {
    }

    public function execute(Builder|Model $model, RepositoryInterface $repository): Builder|Model
    {
        $fieldsSearchable = $repository->getFieldsSearchable();

        if ($this->request->filled('search') && \is_array($fieldsSearchable) && \count($fieldsSearchable)) {
            $model = $this->applySearchConditions($model, $fieldsSearchable);
        }

        return $model;
    }

    protected function parserSearchData($search): array
    {
        $searchData = [];

        if (stripos($search, ':')) {
            $fields = explode(';', $search);

            foreach ($fields as $row) {
                try {
                    list($field, $value) = explode(':', $row);
                    $searchData[$field] = $value;
                } catch (\Exception $e) {
                    // Surround offset error
                }
            }
        }

        return $searchData;
    }

    protected function parserFieldsSearch(
        array $fields = [],
        ?array $searchFields = null,
        ?array $dataKeys = null
    ): array {
        if (null !== $searchFields && \count($searchFields)) {
            $acceptedConditions = config('repository.criteria.acceptedConditions', [
                '=',
                'like',
            ]);
            $originalFields = $fields;
            $fields = [];

            foreach ($searchFields as $index => $field) {
                $field_parts = explode(':', $field);
                $temporaryCondition = $originalFields[$field_parts[0]] ?? false;

                if ($temporaryCondition && 2 === \count($field_parts)) {
                    if (\in_array($field_parts[1], $acceptedConditions, true)) {
                        unset($originalFields[$temporaryCondition]);
                        $field = $field_parts[0];
                        $condition = $field_parts[1];
                        if (str_starts_with($condition, 'not') && $temporaryCondition !== $condition) {
                            throw new \Exception("repository dont support {$condition} operator for `{$field}` filter");
                        }
                        $originalFields[$field] = $condition;
                        $searchFields[$index] = $field;
                    }
                }
            }

            if (null !== $dataKeys && \count($dataKeys)) {
                $searchFields = array_unique(array_merge($dataKeys, $searchFields));
            }

            foreach ($originalFields as $field => $condition) {
                if (is_numeric($field)) {
                    $field = $condition;
                    $condition = '=';
                }
                if (\in_array($field, $searchFields, true)) {
                    $fields[$field] = $condition;
                }
            }

            if (0 === \count($fields)) {
                throw new \Exception(trans('repository::criteria.fields_not_accepted', [
                    'field' => implode(',', $searchFields),
                ]));
            }
        }

        return $fields;
    }

    private function applySearchConditions($model, array $fieldsSearchable)
    {
        $search = $this->request->get(config('repository.criteria.params.search', 'search'));
        $searchFields = $this->request->get(config('repository.criteria.params.searchFields', 'searchFields'));
        $searchJoin = $this->request->get(config('repository.criteria.params.searchJoin', 'searchJoin'));

        $searchFields = \is_array($searchFields) || null === $searchFields ? $searchFields : explode(';', $searchFields);
        $searchData = $this->parserSearchData($search);
        $fields = $this->parserFieldsSearch($fieldsSearchable, $searchFields, array_keys($searchData));

        $modelForceAndWhere = 'and' === strtolower($searchJoin);

        return $model->where(fn ($query) => $this->applySearchQuery($query, $fields, $search, $searchData, $modelForceAndWhere));
    }

    private function applySearchQuery(Builder $query, array $fields, ?string $search, array $searchData, bool $modelForceAndWhere): void
    {
        $isFirstField = true;
        foreach ($fields as $field => $condition) {
            $not = false;
            if (str_starts_with($condition, 'not_')) {
                $not = true;
                $condition = str_replace('not_', '', $condition);
            }
            $value = $this->getSearchValue($field, $condition, $search, $searchData);
            if (null !== $value) {
                $this->applyCondition($query, $field, $condition, $value, $modelForceAndWhere, $isFirstField, $not);
                $isFirstField = false;
            }
        }
    }

    private function getSearchValue(string $field, string $condition, $search, $searchData): mixed
    {
        if (isset($searchData[$field])) {
            return $this->formatSearchValue($field, $condition, $searchData[$field]);
        }
        if (null !== $search && ! \in_array($condition, ['in', 'between'], true)) {
            return $this->formatSearchValue($field, $condition, $search);
        }

        return null;
    }

    private function formatSearchValue($field, $condition, $value): mixed
    {
        if (\in_array($condition, ['like', 'ilike'], true)) {
            return "%{$value}%";
        }
        if ('in' === $condition && $value) {
            $value = explode(',', $value);
            if ('' === trim($value[0]) || $field === $value[0]) {
                $value = null;
            }
        }
        if ('between' === $condition && $value) {
            $value = explode(',', $value);
            if (\count($value) < 2) {
                $value = null;
            }
        }

        return $value;
    }

    private function applyCondition(
        Builder $query,
        string $field,
        string $condition,
        mixed $value,
        bool $modelForceAndWhere,
        bool $isFirstField,
        bool $not,
    ): void {
        $relation = $this->getRelation($field);
        $method = $isFirstField || $modelForceAndWhere ? 'where' : 'orWhere';
        $condition = trim(strtolower($condition));

        if ($relation) {
            $query->{$method.'Has'}(
                $relation, fn ($query) => $this->applyFieldCondition($query, $field, $condition, $value, $method, $not)
            );

            return;
        }

        $this->applyFieldCondition($query, $field, $condition, $value, $method, $not);
    }

    private function getRelation(&$field): ?string
    {
        if (stripos($field, '.')) {
            $explode = explode('.', $field);
            $field = array_pop($explode);

            return implode('.', $explode);
        }

        return null;
    }

    private function applyFieldCondition(
        Builder $query,
        string $field,
        string $condition,
        mixed $value,
        string $method,
        bool $not
    ): void {
        $modelTableName = $query->getModel()->getTable();

        if ($not) {
            $method .= 'Not';
        }
        if ('in' === $condition) {
            $query->{$method.'In'}($modelTableName.'.'.$field, $value);

            return;
        }
        if ('between' === $condition) {
            $query->{$method.'Between'}($modelTableName.'.'.$field, $value);

            return;
        }

        $query->{$method}($modelTableName.'.'.$field, $condition, $value);
    }
}
