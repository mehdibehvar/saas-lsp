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

namespace App\Modules\LMS\Product\Repositories;

use App\Modules\LMS\Product\Entities\ProductOpus;
use App\Repositories\BaseRepository;

class ProductOpusRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'lms_product_id' => 'in',
        'user_id'        => 'in',
        'media_file_id'  => '=',
        'source_file_id' => '=',
        'title'          => 'like',
        'description'    => 'like',
        'status'         => 'in',
        'is_featured'    => '=',
    ];

    public function model()
    {
        return ProductOpus::class;
    }
}
