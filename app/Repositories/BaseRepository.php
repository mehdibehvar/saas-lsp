<?php

namespace App\Repositories;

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
            ->allowedIncludes($this->includes);
    }

    public function queryWithAppliesAndWithoutFilters(): QueryBuilder
    {
        $this->applyCriteria();
        $this->applyScope();

        return QueryBuilder::for($this->model);
    }

    public function findById(int $id): BaseModel|Model|null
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

    abstract public function model();
}
