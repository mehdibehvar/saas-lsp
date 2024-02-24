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

namespace App\Core\Brand\Repositories;

use App\Core\Brand\Entities\Brand;
use App\Repositories\BaseRepository;

class BrandRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'      => '=',
        'slug'    => 'like',
        'name_fa' => 'like',
        'name_en' => 'like',
        'is_main' => 'like',
        'order'   => 'like',
    ];

    public function model()
    {
        return Brand::class;
    }
}
