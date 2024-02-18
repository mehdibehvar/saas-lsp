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

namespace App\Modules\Portfolio\Repositories;

use App\Modules\Portfolio\Entities\Portfolio;
use App\Repositories\BaseRepository;

class PortfolioRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'               => '=',
        'status'           => 'like',
        'name'             => 'like',
        'start_date'       => 'like',
        'end_date'         => 'like',
        'url'              => 'like',
        'description'      => 'like',
        'thumbnail_uri'    => 'like',
        'video_uri'        => 'like',
        'progress_percent' => 'like',
        'brand_id'         => '=',
    ];

    public function model()
    {
        return Portfolio::class;
    }
}
