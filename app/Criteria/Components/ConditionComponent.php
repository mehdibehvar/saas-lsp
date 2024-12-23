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

use Carbon\Carbon;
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

    private function applySearchConditions(Builder|Model $model, array $fieldsSearchable)
    {
        $search       = $this->request->get(config('repository.criteria.params.search', 'search'));
        $searchFields = $this->request->get(config('repository.criteria.params.searchFields', 'searchFields'));
        $searchJoin   = $this->request->get(config('repository.criteria.params.searchJoin', 'searchJoin'));

        if (null !== $searchFields) {
            $searchFields = \is_string($searchFields) ? html_entity_decode($searchFields, ENT_QUOTES | ENT_HTML5) : $searchFields;
            $searchFields = \is_array($searchFields) ? $searchFields : explode(';', $searchFields);
            $searchFields = array_filter($searchFields);
        }

        $searchData   = $this->parserSearchData($search);
        $fields       = ParserFieldSearch::parse($fieldsSearchable, $searchFields, array_keys($searchData));

        $modelForceAndWhere = $searchJoin && 'and' === strtolower($searchJoin);

        return $model->where(fn ($query) => $this->applySearchQuery($query, $fields, $search, $searchData, $modelForceAndWhere));
    }

    private function applySearchQuery(Builder $query, array $fields, ?string $search, array $searchData, bool $modelForceAndWhere): void
    {
        $isFirstField = true;
        foreach ($fields as $field => $condition) {
            $not = false;
            if (str_starts_with($condition, 'not_')) {
                $not       = true;
                $condition = str_replace('not_', '', $condition);
            }
            $value = $this->getSearchValue($field, $condition, $search, $searchData);
            if (null !== $value) {
                $this->applyCondition($query, $field, $condition, $value, $modelForceAndWhere, $isFirstField, $not);
                $isFirstField = false;
            }
        }
    }

    private function getSearchValue(string $field, string $condition, ?string $search, array $searchData): mixed
    {
        if (isset($searchData[$field])) {
            return $this->formatSearchValue($field, $condition, $searchData[$field]);
        }
        if (null !== $search && !\in_array($condition, ['in', 'between'], true)) {
            return $this->formatSearchValue($field, $condition, $search);
        }

        return null;
    }

    private function formatSearchValue(string $field, string $condition, mixed $value): mixed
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
            if ($value === 'today') {
                $value = [now()->startOfDay(), now()->endOfDay()];
            } else {
                $value = explode(',', $value);
            }
            if (\count($value) < 2) {
                $value = null;
            }
        }

        if (is_string($value) && str($value)->contains('datetime-')) {
            $value = date('Y-m-d H:i:s', (int) str($value)->remove('datetime-')->value());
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
        $relation  = $this->getRelation($field);
        $method    = $isFirstField || $modelForceAndWhere ? 'where' : 'orWhere';
        $condition = trim(strtolower($condition));

        if ($relation) {
            $query->{$method . 'Has'}(
                $relation,
                fn ($query) => $this->applyFieldCondition($query, $field, $condition, $value, $method, $not)
            );

            return;
        }

        $this->applyFieldCondition($query, $field, $condition, $value, $method, $not);
    }

    private function getRelation(&$field): ?string
    {
        if (stripos($field, '.')) {
            $explode = explode('.', $field);
            $field   = array_pop($explode);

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
            $query->{$method . 'In'}($modelTableName . '.' . $field, $value);

            return;
        }
        if ('between' === $condition) {
            $query->{$method . 'Between'}($modelTableName . '.' . $field, $value);

            return;
        }

        $query->{$method}($modelTableName . '.' . $field, $condition, $value);
    }

    private function parserSearchData(?string $search): array
    {
        $searchData = [];

        $search = $this->checkDateTimeFormat($search);

        if (stripos($search, ':')) {
            $fields = explode(';', $search);

            foreach ($fields as $row) {
                try {
                    list($field, $value) = explode(':', $row);
                    $searchData[$field]  = $value;
                } catch (\Exception $e) {
                    // Surround offset error
                }
            }
        }

        return $searchData;
    }

    private function checkDateTimeFormat(?string $search): string
    {
        $datePattern = '/\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/';

        preg_match_all($datePattern, $search, $matches);

        foreach ($matches[0] as $match) {
            $search = str_replace($match, 'datetime-'.strtotime($match), $search);
        }

        return $search;
    }
}
