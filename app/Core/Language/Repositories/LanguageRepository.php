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

namespace App\Core\Language\Repositories;

use App\Core\Language\Entities\Language;
use App\Core\Language\Enums\Status;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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
            ->get()
        ;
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
            ->paginate()
        ;
    }
}
