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

use App\Modules\LMS\Product\Criterias\ProductItemCountAndProductCountByTypeCriteria;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class ProductItemRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'product_id'   => '=',
        'parent_id'    => '=',
        'type'         => 'in',
        'title'        => 'like',
        'is_demo'      => '=',
        'is_wrapper'   => '=',
        'order'        => '=',
        'creator_id'   => '=',
        'published_at' => '=',
    ];

    public function model()
    {
        return ProductItem::class;
    }

    public function getItemCountByProductTypes(array $productTypes): Collection
    {
        return $this->newQuery()
            ->whereNot('published_at', null)
            ->pushCriteria(resolve(ProductItemCountAndProductCountByTypeCriteria::class, [
                'types' => $productTypes,
            ]))
            ->get()
        ;
    }
}
