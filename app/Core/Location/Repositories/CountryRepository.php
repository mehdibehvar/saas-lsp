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

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\Country;
use App\Repositories\BaseRepository;

class CountryRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
    ];

    public function model()
    {
        return Country::class;
    }
}
