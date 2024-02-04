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

namespace App\Modules\LMS\Faculty\Repositories;

use App\Modules\LMS\Faculty\Criterias\FacultyCountAndProductCountByTypeCriteria;
use App\Modules\LMS\Faculty\Entities\ProductFaculty;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class ProductFacultyRepository extends BaseRepository
{
    protected $fieldSearchable = [
    ];

    public function model()
    {
        return ProductFaculty::class;
    }

    public function getFacultyCountByProductTypes(array $types): Collection
    {
        return $this->newQuery()
            ->pushCriteria(resolve(FacultyCountAndProductCountByTypeCriteria::class, [
                'types' => $types,
            ]))
            ->get()
        ;
    }
}
