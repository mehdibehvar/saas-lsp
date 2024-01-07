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

namespace App\Modules\Shop\Http\Controllers\API\V3\Client;

use App\Core\Attribute\Http\Transformers\V3\Client\AttributeTransformer;
use App\Core\Attribute\Utility\AttributeUtility;
use App\Core\Term\Criteria\ShopParentCategoryCriteria;
use App\Core\Term\Entities\Term;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\Term\Repositories\TermRepository;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Shop\Criteria\Variant\FilterByCategoryIdCriteria;
use App\Modules\Shop\Criteria\Variant\HasInventoryCriteria;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductFilterTransformer;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\Shop\Repositories\ProductRepository;
use App\Modules\Shop\Repositories\VariantRepository;
use Illuminate\Http\Request;

class ProductController extends BaseClientAPIController
{
    protected VariantRepository $variantRepository;
    protected TermRepository $termRepository;
    protected AttributeTransformer $attributeTransformer;
    protected ProductFilterTransformer $productFilterTransformer;
    protected TermTransformer $termTransformer;

    public function __construct(
        VariantRepository        $variantRepository,
        TermRepository           $termRepository,
        AttributeTransformer     $attributeTransformer,
        ProductFilterTransformer $productFilterTransformer,
        TermTransformer          $termTransformer,
    )
    {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
        $this->variantRepository = $variantRepository;
        $this->termRepository = $termRepository;
        $this->attributeTransformer = $attributeTransformer;
        $this->productFilterTransformer = $productFilterTransformer;
        $this->termTransformer = $termTransformer;
    }

    public function filter(Request $request)
    {
        $attributes = [];
        $categories = $this->termRepository->pushCriteria(ShopParentCategoryCriteria::class)->all();
        $this->variantRepository->pushCriteria(HasInventoryCriteria::class);

        if ($request->filled('category_id')) {
            $categoryId = $request->get('category_id');
            $this->termRepository->skipCriteria()->all();
            $category = $this->termRepository->find($categoryId);
            $categories = $this->termRepository->findByField('parent_id', $categoryId)->all();
            $attributes = AttributeUtility::getAllAttributesForCategory($category, (int)$categoryId);
            $this->variantRepository->pushCriteria(new FilterByCategoryIdCriteria((int)$categoryId));
        }

        $minPrice = $this->variantRepository->min('price_percent');
        $maxPrice = $this->variantRepository->max('price_percent');

        $this->productFilterTransformer->pushKeyValue('attributes', $attributes, $this->attributeTransformer);
        $this->productFilterTransformer->pushKeyValue('categories', $categories, $this->termTransformer);
        $this->productFilterTransformer->pushKeyValue('min_price', null === $minPrice ? 0 : $minPrice);
        $this->productFilterTransformer->pushKeyValue('max_price', null === $maxPrice ? 0 : $maxPrice);

        return $this->response->success($this->productFilterTransformer->transformOne([])->toArray());
    }
}
