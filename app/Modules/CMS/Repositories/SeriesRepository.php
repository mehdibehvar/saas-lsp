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

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Entities\Series;
use App\Repositories\BaseRepository;

/**
 * Class SeriesRepository.
 */
class SeriesRepository extends BaseRepository
{
    /**
     * Searchable fields configuration for the Series entity.
     *
     * @var array<string, string>
     */
    protected $fieldSearchable = [
        'title_fa' => 'like',
        'title_en' => 'like',
        'slug'     => 'like',
        'type'     => '=',
        'status'   => '=',
        'user'     => '=',
    ];

    /**
     * Returns the fully qualified class name of the model.
     *
     * @return string The Series model class name
     */
    public function model(): string
    {
        return Series::class;
    }

    /**
     * Returns an array of searchable fields and their search operators.
     *
     * @return array<string, string> Array of field names and their corresponding search operators
     */
    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }
}
