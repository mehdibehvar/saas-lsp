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
use App\Utilities\ModelHashId;
use Doctrine\DBAL\Query\QueryBuilder as DBALQueryBuilder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Eloquent\BaseRepository as BaseRepo;
use Prettus\Repository\Events\RepositoryEntityCreated;
use Prettus\Repository\Events\RepositoryEntityUpdated;
use Prettus\Repository\Events\RepositoryEntityUpdating;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;
use Spatie\QueryBuilder\QueryBuilder;
use Prettus\Repository\Events\RepositoryEntityCreating;

/**
 * @property Builder $model
 */
abstract class BaseRepository extends BaseRepo
{
    protected array $customFilters = [];

    private array $filters = [];

    private array $sorts = [];

    private array $fields = [];

    private array $includes = [];

    private array $whiteListOperators = ['>=', '<=', '<', '>'];

    public function getCustomFilters(): array
    {
        return $this->customFilters;
    }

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

    public function when($value = null, ?callable $callback = null, ?callable $default = null): self
    {
        $this->model = $this->model->when($value, $callback, $default);

        return $this;
    }

    public function whereUnique(string $column, mixed $value): self
    {
        $table = $this->model->getModel()->getTable();

        $unique = $this->checkExistUniqueField(
            database: $this->getModel()->getConnection()->getDatabaseName(),
            table: $table,
            column: $column
        );
        if (!$unique) {
            throw new RepositoryException("This {$column} is not unique for this table: {$table}");
        }

        if ('id' === $column) {
            $value = ModelHashId::decode($value);
        }

        $this->where($column, '=', $value);

        return $this;
    }

    public function where(string $column, mixed $operator, mixed $value = null): self
    {
        $this->pushCriteria(resolve(WhereCriteria::class, compact('column', 'operator', 'value')));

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

        return (int) $this->model->update($attributes);
    }

    public function deleteAll(): int
    {
        $this->applyCriteria();
        $this->applyScope();

        return (int) $this->model->delete();
    }

    public function with($relations): self
    {
        if (empty($relations)) {
            return $this;
        }

        $this->model = $this->model->withNotOverwritten($relations);

        return $this;
    }

    public function withCount($relations): self
    {
        if (empty($relations)) {
            return $this;
        }

        if (\is_string($relations)) {
            $relations = [$relations];
        }

        if (Arr::isAssoc($relations)) {
            $this->model = $this->model->withCount($relations);

            return $this;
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

    public function chunkById(int $limit, callable $callback)
    {
        $this->applyCriteria();
        $this->applyScope();

        $presenterFunction = \Closure::bind(function ($results, $page) use (&$callback) {
            return $callback($this->parserResult($results), $page);
        }, $this);

        return $this->model->chunkById($limit, $presenterFunction);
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

    public function attach($id, $relation, array $attributes = []): void
    {
        $this->find($id)->{$relation}()->attach($attributes);
    }

    public function detach($id, $relation, $ids = null): int
    {
        return $this->find($id)->{$relation}()->detach($ids);
    }

    public function find($id, $columns = ['*'])
    {
        $this->applyCriteria();
        $this->applyScope();
        $model = $this->model->find($id, $columns);
        $this->resetModel();

        return $this->parserResult($model);
    }

    public function findOrFail($id, $columns = ['*'])
    {
        $this->applyCriteria();
        $this->applyScope();
        $model = $this->model->findOrFail($id, $columns);
        $this->resetModel();

        return $this->parserResult($model);
    }

    /**
     * Apply criteria in current Query.
     *
     * @return $this
     */
    protected function applyCriteria(): self|static
    {
        if (true === $this->skipCriteria) {
            return $this;
        }

        $criteria = $this->getCriteria();

        if ($criteria) {
            foreach ($criteria as $c) {
                if ($c instanceof CriteriaInterface) {
                    $reflection        = new \ReflectionClass($c);
                    $constructor       = $reflection->getConstructor();
                    $constructorParams = $constructor ? $constructor->getParameters() : [];

                    foreach ($constructorParams as $param) {
                        $paramName          = $param->getName();
                        $reflectionProperty = $reflection->getProperty($paramName);
                        $paramValue         = $reflectionProperty->getValue($c);
                        $sanitizedParams    = html_anti_xss_recursive($paramValue, $this->whiteListOperators);
                        $reflectionProperty->setValue($c, $sanitizedParams);
                    }

                    $this->model = $c->apply($this->model, $this);
                }
            }
        }

        $this->model = $this->sanitizeQuery($this->model);

        return $this;
    }

    /**
     * Sanitize query to prevent XSS attacks.
     *
     * @param Builder|DBALQueryBuilder|Model $query
     */
    protected function sanitizeQuery($query): Builder|DBALQueryBuilder|Model
    {
        if ($query instanceof Model) {
            foreach ($query->getAttributes() as $key => $value) {
                if (\is_string($value)) {
                    $query->{$key} = html_anti_xss($value, $this->whiteListOperators);
                }
            }
        } elseif ($query instanceof DBALQueryBuilder) {
            foreach ($query->getBindings() as $key => $value) {
                if (\is_string($value)) {
                    $query->setBinding($key, html_anti_xss($value, $this->whiteListOperators));
                }
            }
        } elseif ($query instanceof Builder) {
            $columns = $query->getModel()->getConnection()->getSchemaBuilder()->getColumnListing($query->getModel()->getTable());

            $mustReplace = false;
            foreach ($columns as $key => $column) {
                $secCol        = html_anti_xss($column, $this->whiteListOperators);
                $columns[$key] = $secCol;
                if ($secCol !== $column) {
                    $mustReplace = true;
                }
            }

            if ($mustReplace) {
                $query->select($columns);
            }
        }

        return $query;
    }

    private function checkExistUniqueField(string $database, string $table, string $column): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $database)
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', $column)
            ->where('NON_UNIQUE', 0)
            ->exists()
        ;
    }

    /**
     * Save a new entity in repository
     *
     * @param array|Model $attributes
     *
     * @throws RepositoryException
     * @throws ValidatorException
     */
    public function create(array|Model $attributes)
    {
        if($attributes instanceof Model) {
            event(new RepositoryEntityCreating($this, $attributes->toArray()));

            $attributes->save();
            $this->resetModel();

            event(new RepositoryEntityCreated($this, $attributes));

            return $this->parserResult($attributes);
        }

        return parent::create($attributes);
    }

    /**
     * @throws RepositoryException
     * @throws ValidatorException
     */
    public function update(array|Model $attributes, $id)
    {
        if ($attributes instanceof Model) {
            $this->applyScope();

            $temporarySkipPresenter = $this->skipPresenter;
            $this->skipPresenter();

            if ($attributes->getKey() == $id) {
                $model = $attributes;
            } else {
                $model = $this->model->findOrFail($id);
                $model->fill($attributes->toArray());
            }

            event(new RepositoryEntityUpdating($this, $model));

            $model->save();

            $this->skipPresenter($temporarySkipPresenter);
            $this->resetModel();

            event(new RepositoryEntityUpdated($this, $model));

            return $this->parserResult($model);
        }

        return parent::update($attributes, $id);
    }
}
