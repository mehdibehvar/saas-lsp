<?php

declare(strict_types=1);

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
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;

class ProductItemRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'product_id' => '=',
        'parent_id' => '=',
        'type' => 'in',
        'title' => 'like',
        'is_demo' => '=',
        'is_wrapper' => '=',
        'order' => '=',
        'creator_id' => '=',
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
            ->get();
    }

    /**
     * Find or create a demo chapter for a product
     *
     * @throws RepositoryException
     * @throws ValidatorException
     */
    public function findOrCreateChapterForProduct(
        Product $product,
        int $creatorId,
    ): ProductItem {
        $demoChapter = $this->findWhere([
            'product_id' => $product->id,
            'type' => ProductItemType::Chapter,
            'title' => 'معرفی دوره',
        ])->first();

        if ($demoChapter) {
            return $demoChapter;
        }

        return $this->create([
            'product_id' => $product->id,
            'type' => ProductItemType::Chapter,
            'title' => 'معرفی دوره',
            'description' => 'معرفی و آشنایی با محتوای دوره',
            'creator_id' => $creatorId,
            'published_at' => now(),
        ]);
    }
}
