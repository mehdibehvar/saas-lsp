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

namespace App\Modules\Shop\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Utility\AttributeUtility;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Modules\Shop\DTOs\CreateOrUpdateProductDTO;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Utility\ProductUtility;
use App\Modules\Shop\Validators\CreateOrUpdateProductValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $product = Product::first();
        $products = (new ProductFilter())
            ->select()
            ->search($request->get('s'))
            ->byCategory($request)
            ->byHasInventory($request)
            ->whereNotIn('id', $request->get('nti'))
            ->with(['category', 'variants', 'images.attachment'])
            ->withCount('cartItemsPaid')
            ->latest()
            ->paginate();


        if ($request->filled('category')) {
            $category = Term::findOrFail($request->get('category'));
        }

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'products' => $products,
            ]);
        }

        return WebResponse::view('modules.shop.product.list', get_defined_vars());
    }

    public function add(Request $request)
    {
        $categoryId = (int)$request->get('category_id');
        $category = Term::findOrFail($categoryId);
        if ($request->ajax()) {
            $nonEffectiveAttr = AttributeUtility::getAllAttributesForCategory($category, $categoryId, isEffectiveInPrice: false);
            $effectiveAttr = AttributeUtility::getAllAttributesForCategory($category, $categoryId);
            $additivesAttr = AttributeUtility::getAllAttributesForCategory(
                $category,
                $categoryId,
                isEffectiveInPrice: false,
                template: AttributeTemplate::Additive->value
            );
            return JsonResponse::json('', 200, [
                'category' => $category,
                'attributes' => $nonEffectiveAttr,
                'effective_attribute' => $effectiveAttr->first(),
                'additives' => $additivesAttr,
            ]);
        }
        $statuses = ProductStatus::persianListWithLabelValues();
        $storageApiKey = generateStorageJWTToken(auth()->id());

        return WebResponse::view('modules.shop.product.form-add', get_defined_vars());
    }

    public function addNewProduct(Request $request)
    {
        $categoryId        = (int) $request->get('category_id');
        $category          = Term::findOrFail($categoryId);
        $effectiveAttr     = AttributeUtility::getAllAttributesForCategory($category, $categoryId, false);
        $noneEffectiveAttr = AttributeUtility::getAllAttributesForCategory($category, $categoryId);
        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'category'            => $category,
                'attributes'          => $effectiveAttr,
                'effective_attribute' => $noneEffectiveAttr->first(),
            ]);
        }
        $statuses      = ProductStatus::persianListWithLabelValues();
        $storageApiKey = generateStorageJWTToken(auth()->id());

        return WebResponse::view('modules.shop.product.form-new-add', get_defined_vars());
    }
    
    public function save(Request $request)
    {
        $saveProductValidator = CreateOrUpdateProductValidator::validateOrFail($request->all());
        $productDTO = CreateOrUpdateProductDTO::fromRequest($saveProductValidator->validated());
        if (!$request->filled('product_id')) {
            $product = Product::create($productDTO->getCreationData());
        }
        if ($request->filled('product_id')) {
            $product = Product::find($request->get('product_id'));
            $product->update($productDTO->getUpdateData());
        }
        ProductUtility::syncAttributes($product, $request);
        ProductUtility::syncImages($product, $request);
        ProductUtility::syncVariants($product, $request);
        ProductUtility::syncAdditives($product, $request);

        return JsonResponse::success('محصول با موفقیت ذخیره شد.');
    }

    public function edit(Product $product, Request $request)
    {
        if ($request->ajax()) {
            $product = $product->load('category', 'brand', 'galleryImages', 'variants.attribute', 'variants.value');
            $attributes = $product->attributes = $product->attributes()->get()->map(static function ($m) {
                return [
                    'attribute_id' => $m->id,
                    'value_id' => $m->pivot->value_id,
                ];
            });
            $additives = $product->additives = $product->additives()->get()->map(static function ($m) {
                return [
                    'attribute_id' => $m->id,
                ];
            });
            $product->recommended_products = Product::whereIn('id', $product->recommended_products)
                ->with('category')->get();

            $additiveValues = [];
            $values = [];
            foreach ($attributes as $attribute) {
                $values[$attribute['attribute_id']] = $attribute['value_id'];
            }
            foreach ($additives as $additive) {
                $additiveValues[$additive['attribute_id']] = [$additive['attribute_id']];
            }
            $product->attributes = $values;
            $product->additives = $additiveValues;

            $effectiveAttr =
                AttributeUtility::getAllAttributesForCategory($product->category, $product->category_id, false);
            $nonEffectiveAttr =
                AttributeUtility::getAllAttributesForCategory($product->category, $product->category_id);
            $additivesAttr = AttributeUtility::getAllAttributesForCategory(
                $product->category,
                $product->category_id,
                isEffectiveInPrice: false,
                template: AttributeTemplate::Additive->value
            );
            return JsonResponse::json('', 200, [
                'product' => $product,
                'attributes' => $effectiveAttr,
                'effective_attribute' => $nonEffectiveAttr->first(),
                'additives' => $additivesAttr,
            ]);
        }
        $statuses = ProductStatus::persianListWithLabelValues();
        $storageApiKey = generateStorageJWTToken(auth()->id());

        return WebResponse::view('modules.shop.product.form-edit', get_defined_vars());
    }

    public function delete(Product $product)
    {
        $product->delete();

        return JsonResponse::success('محصول با موفقیت حذف شد.');
    }

    public function images(Request $request)
    {
        $attachment = Attachment::createOrUpdate($request->get('file'));

        return JsonResponse::success('تصویر با موفقیت ذخیره شد.', [
            'attachment' => $attachment,
            'is_main' => false,
        ]);
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key = $request->get('key', 'id');
        $value = $request->get('value', 'title_fa');

        $data = (new ProductFilter())
            ->select(["{$key} as key", "{$value} as value"])
            ->search($searchKey)
            ->latest()
            ->paginate($request->get('p', config('pagination.default_per_page')));

        return JsonResponse::success('', compact('data'));
    }
}
