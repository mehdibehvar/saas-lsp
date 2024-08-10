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

use App\Modules\LMS\Product\Criterias\SumDurationCriteria;
use App\Modules\LMS\Product\Entities\Product;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'                   => 'in',
        'type'                 => 'in',
        'age_range'            => 'in',
        'support_type'         => 'in',
        'slug'                 => 'like',
        'title'                => 'like',
        'starts_at'            => 'like',
        'category_id'          => '=',
        'pre_reqs'             => 'like',
        'estimated_time'       => 'like',
        'price'                => '=',
        'max_discount_percent' => 'like',
        'status'               => 'in',
        'is_on_sale'           => '=',
        'required_interview'   => '=',
        'use_streaming'        => '=',
        'creator_id'           => '=',
        'terms.slug'           => 'not_in',
        'tags.slug'            => 'not_in',
        'categories.slug'      => 'not_in',
    ];

    public function model()
    {
        return Product::class;
    }

    public function getProductDurationSumByProductTypes(array $types): Collection
    {
        return $this->newQuery()
            ->where('is_on_sale', true)
            ->whereIn('type', $types)
            ->pushCriteria(resolve(SumDurationCriteria::class))
            ->get()
        ;
    }
}
