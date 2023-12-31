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

namespace App\Modules\Shop\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attribute\Utility\AttributeUtility;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Modules\Shop\DTOs\CreateOrUpdateProductDTO;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Entities\Variant;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Validators\CreateOrUpdateProductValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $product  = Product::first();
        $products = (new ProductFilter())
            ->select()
            ->search($request->get('s'))
            ->whereNotIn('id', $request->get('nti'))
            ->with(['category'])
            ->latest()
            ->paginate()
        ;

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'products' => $products,
            ]);
        }

        return WebResponse::view('modules.shop.product.list', get_defined_vars());
    }

    public function add(Request $request)
    {
        $categoryId        = $request->get('category_id');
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

        return WebResponse::view('modules.shop.product.form-add', get_defined_vars());
    }

    public function save(Request $request)
    {
        $saveProductValidator = CreateOrUpdateProductValidator::validateOrFail($request->all());
        $productDTO           = CreateOrUpdateProductDTO::fromRequest($saveProductValidator->validated());
        if (!$request->filled('product_id')) {
            $product = Product::create($productDTO->getCreationData());
        }
        if ($request->filled('product_id')) {
            $product = Product::find($request->get('product_id'));
            $product->update($productDTO->getUpdateData());
        }
        $this->syncAttributes($product, $request);
        $this->syncImages($product, $request);
        $this->syncVariants($product, $request);

        return JsonResponse::success('محصول با موفقیت ذخیره شد.');
    }

    public function edit(Product $product, Request $request)
    {
        if ($request->ajax()) {
            $product    = $product->load('category', 'brand', 'galleryImages', 'variants.attribute', 'variants.value');
            $attributes = $product->attributes = $product->attributes()->get()->map(static function ($m) {
                return [
                    'attribute_id' => $m->id,
                    'value_id'     => $m->pivot->value_id,
                ];
            });
            $product->recommended_products = Product::whereIn('id', $product->recommended_products)
                ->with('category')->get()
            ;
            $values = [];
            foreach ($attributes as $attribute) {
                $values[$attribute['attribute_id']] = $attribute['value_id'];
            }
            $product->attributes = $values;
            $effectiveAttr       =
                AttributeUtility::getAllAttributesForCategory($product->category, $product->category_id, false);
            $nonEffectiveAttr =
                AttributeUtility::getAllAttributesForCategory($product->category, $product->category_id);

            return JsonResponse::json('', 200, [
                'product'             => $product,
                'attributes'          => $effectiveAttr,
                'effective_attribute' => $nonEffectiveAttr->first(),
            ]);
        }
        $statuses      = ProductStatus::persianListWithLabelValues();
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
            'is_main'    => false,
        ]);
    }

    public function syncImages(Product $product, Request $request): void
    {
        $images     = $request->get('gallery_images') ?? [];
        $currentIds = $product->galleryImages()->get()->pluck('id')->toArray();
        $newIds     = collect($images)->pluck('id')->toArray();
        $diffIds    = array_diff($currentIds, $newIds);
        GalleryImage::destroy($diffIds);
        foreach ($images as $image) {
            if (!isset($image['id'])) {
                $product->galleryImages()->create([
                    'attachment_id' => $image['attachment']['id'],
                    'is_main'       => $image['is_main'],
                ]);

                continue;
            }
            $galleryImage          = GalleryImage::find($image['id']);
            $galleryImage->is_main = (bool) $image['is_main'];
            $galleryImage->save();
        }
    }

    public function syncVariants(Product $product, Request $request): void
    {
        $variants   = $request->get('variants') ?? [];
        $currentIds = $product->variants()->get()->pluck('id')->toArray();
        $newIds     = collect($variants)->pluck('id')->toArray();
        $diffIds    = array_diff($currentIds, $newIds);
        Variant::destroy($diffIds);
        foreach ($variants as $variant) {
            $data = [
                'attribute_id'       => $variant['attribute_id'],
                'attribute_value_id' => $variant['attribute_value_id'],
                'price'              => $variant['price'],
                'price_percent'      => $variant['price_percent'],
                'min_buy'            => $variant['min_buy'],
                'max_buy'            => $variant['max_buy'],
                'inventory'          => $variant['inventory'],
            ];
            if (!isset($variant['id'])) {
                $product->variants()->create($data);

                continue;
            }
            $selectedVariant = Variant::find($variant['id']);
            $selectedVariant->update($data);
        }
    }

    private function syncAttributes(Product $product, Request $request): void
    {
        $data = [];
        foreach ($request->get('attributes') as $key => $value) {
            if (null !== $value) {
                $data[$key] = [
                    'value_id' => $value,
                ];
            }
        }
        $product->attributes()->sync($data);
    }
}
