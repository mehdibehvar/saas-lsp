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

namespace App\Repositories;

use App\Criteria\WhereCriteria;
use App\Criteria\WhereInCriteria;
use App\Models\BaseModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Eloquent\BaseRepository as BaseRepo;
use Prettus\Repository\Exceptions\RepositoryException;
use Spatie\QueryBuilder\QueryBuilder;

abstract class BaseRepository extends BaseRepo
{
    private array $filters = [];

    private array $sorts = [];

    private array $fields = [];

    private array $includes = [];

    public function queryWithAppliesAndFilter(): QueryBuilder
    {
        $this->applyCriteria();
        $this->applyScope();

        return QueryBuilder::for($this->model)
            ->allowedFilters([...$this->filters])
            ->allowedSorts($this->sorts)
            ->allowedFields($this->fields)
            ->allowedIncludes($this->includes)
        ;
    }

    public function queryWithAppliesAndWithoutFilters(): QueryBuilder
    {
        $this->applyCriteria();
        $this->applyScope();

        return QueryBuilder::for($this->model);
    }

    public function findById(int $id): null|BaseModel|Model
    {
        return $this->queryWithAppliesAndWithoutFilters()->find($id);
    }

    public function pagination(): LengthAwarePaginator
    {
        return $this->queryWithAppliesAndFilter()->paginate();
    }

    /**
     * @throws RepositoryException
     */
    public function newQuery(): self
    {
        $this->resetModel();
        $this->resetCriteria();
        $this->resetScope();

        return $this;
    }

    public function createIfNotExist(array $conditions, array $attributes)
    {
        return QueryBuilder::for($this->model)->firstOrCreate($conditions, $attributes);
    }

    public function dd(): void
    {
        $this->queryWithAppliesAndFilter()->dd();
    }

    public function where(string $column, mixed $value = null, string $operator = '='): self
    {
        $this->pushCriteria(resolve(WhereCriteria::class, compact('column', 'value', 'operator')));

        return $this;
    }

    public function whereNot(string $column, mixed $value = null): self
    {
        $operator = '!=';
        $this->pushCriteria(resolve(WhereCriteria::class, compact('column', 'value', 'operator')));

        return $this;
    }

    public function whereIn(string $column, array $values): self
    {
        $not = false;
        $this->pushCriteria(resolve(WhereInCriteria::class, compact('column', 'values', 'not')));

        return $this;
    }

    public function whereNotIn(string $column, array $values): self
    {
        $not = true;
        $this->pushCriteria(resolve(WhereInCriteria::class, compact('column', 'values', 'not')));

        return $this;
    }

    public function updateAll(array $attributes): int
    {
        $this->applyCriteria();
        $this->applyScope();

        return (int)$this->model->update($attributes);
    }

    public function with($relations)
    {
        if (empty($relations)) {
            return $this;
        }

        $this->model = $this->model->withNotOverwritten($relations);

        return $this;
    }

    public function withCount($relations)
    {
        if (empty($relations)) {
            return $this;
        }

        if (\is_string($relations)) {
            $relations = [$relations];
        }

        foreach ($relations as $relation) {
            if (str($relation)->contains('.')) {
                $with        = str($relation)->beforeLast('.')->value();
                $withCount   = str($relation)->afterLast('.')->value();
                $this->model = $this->model->withNotOverwritten([
                    $with => static fn ($query) => $query->withCount($withCount),
                ]);
            } else {
                $this->model = $this->model->withCount($relation);
            }
        }

        return $this;
    }

    public function chunk(int $limit, callable $callback)
    {
        $this->applyCriteria();
        $this->applyScope();

        $presenterFunction = \Closure::bind(function ($results, $page) use (&$callback) {
            return $callback($this->parserResult($results), $page);
        }, $this);

        return $this->model->chunk($limit, $presenterFunction);
    }

    public function getQuery(): string
    {
        $this->applyCriteria();
        $this->applyScope();

        $query = str_replace(['?'], ['\'%s\''], $this->model->toSql());

        return vsprintf($query, $this->model->getBindings());
    }

    public function firstOrFail($columns = ['*'])
    {
        $this->applyCriteria();
        $this->applyScope();

        $results = $this->model->firstOrFail($columns);

        $this->resetModel();

        return $this->parserResult($results);
    }
}
