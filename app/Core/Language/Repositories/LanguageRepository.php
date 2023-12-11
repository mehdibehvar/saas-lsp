<?php

namespace App\Core\Language\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Core\Language\Entities\Language;
use App\Core\Language\Enums\Status;
use Spatie\QueryBuilder\QueryBuilder;

class LanguageRepository extends BaseRepository
{
    /**
     * @var array|string[]
     */
    private array $filters = [
        'key',
        'name',
        'status',
    ];

    /**
     * @var array|string[]
     */
    private array $sorts = [
        'key',
        'name',
        'created_at',
        'updated_at',
    ];

    /**
     * @var array|string[]
     */
    private array $fields = [
        'key',
        'name',
        'icon',
        'status',
        'created_at',
        'updated_at',
    ];

    private array $includes = [];

    /**
     * Language model.
     *
     * @return string
     */
    public function model()
    {
        return Language::class;
    }

    /**
     * Get active languages global params.
     *
     * @return Builder[]|Collection
     */
    public function getActiveLanguages()
    {
        return $this->model::query()
            ->select([
                'key',
                'name',
                'icon',
            ])
            ->where('status', '=', Status::ACTIVE)
            ->get();
    }

    /**
     * @return LengthAwarePaginator
     */
    public function paginateWithFilter()
    {
        $this->applyCriteria();

        return QueryBuilder::for($this->model)
            ->allowedFilters([...$this->filters])
            ->allowedSorts($this->sorts)
            ->allowedFields($this->fields)
            ->allowedIncludes($this->includes)
            ->paginate();
    }
}
