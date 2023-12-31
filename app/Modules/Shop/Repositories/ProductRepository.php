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

namespace App\Modules\Shop\Repositories;

use App\Core\Attribute\Utility\AttributeUtility;
use App\Core\Term\Entities\Term;
use App\Modules\Shop\Entities\Product;
use Prettus\Repository\Eloquent\BaseRepository;

class ProductRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'title_fa'          => 'like',
        'title_en'          => 'like',
        'meta'              => 'like',
        'slug'              => 'like',
        'short_description' => 'like',
        'long_description'  => 'like',
        'category_id'       => '=',
        'brand_id'          => '=',
        'status'            => 'in',
    ];

    public function model()
    {
        return Product::class;
    }

    public function filterByCategory($categoryId)
    {
        $category             = Term::findOrFail($categoryId);
        $filterableAttributes = AttributeUtility::getAllAttributesForCategory($category, $categoryId);
        $categories           = Term::whereParentId($categoryId)->get();

        $variants = $this->model->whereHas('variants', static function ($query) use ($categoryId): void {
            $query->where('category_id', $categoryId)->where('inventory', '>=', 1);
        })->get();

        return [
            'attributes' => $filterableAttributes,
            'categories' => $categories,
            'variants'   => $variants,
        ];
    }

    public function filterAllCategories()
    {
        $categories = Term::whereType('category')->whereModule('shop')->whereNull('parent_id')->get();
        $variants   = $this->all();

        return [
            'attributes' => [],
            'categories' => $categories,
            'variants'   => $variants,
        ];
    }
}
