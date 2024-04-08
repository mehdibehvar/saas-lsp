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

namespace App\Modules\Shop\Utility;

use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Entities\Variant;
use Illuminate\Http\Request;

class ProductUtility
{
    public static function syncImages(Product $product, Request $request): void
    {
        $images = $request->get('gallery_images') ?? [];
        $currentIds = $product->galleryImages()->get()->pluck('id')->toArray();
        $newIds = collect($images)->pluck('id')->toArray();
        $diffIds = array_diff($currentIds, $newIds);
        GalleryImage::destroy($diffIds);
        foreach ($images as $image) {
            if (!isset($image['id'])) {
                $product->galleryImages()->create([
                    'attachment_id' => $image['attachment']['id'],
                    'is_main' => $image['is_main'],
                ]);

                continue;
            }
            $galleryImage = GalleryImage::find($image['id']);
            $galleryImage->is_main = (bool)$image['is_main'];
            $galleryImage->save();
        }
    }

    public static function syncVariants(Product $product, Request $request): void
    {
        $variants = $request->get('variants') ?? [];
        $currentIds = $product->variants()->get()->pluck('id')->toArray();
        $newIds = collect($variants)->pluck('id')->toArray();
        $diffIds = array_diff($currentIds, $newIds);
        Variant::destroy($diffIds);
        foreach ($variants as $variant) {
            $data = [
                'attribute_id' => $variant['attribute_id'],
                'attribute_value_id' => $variant['attribute_value_id'],
                'price' => $variant['price']['main'],
                'price_percent' => $variant['price_percent']['main'],
                'min_buy' => $variant['min_buy'],
                'max_buy' => $variant['max_buy'],
                'inventory' => $variant['inventory'],
            ];
            if (!isset($variant['id'])) {
                $product->variants()->create($data);

                continue;
            }
            $selectedVariant = Variant::find($variant['id']);
            $selectedVariant->update($data);
        }
    }

    public static function syncAttributes(Product $product, Request $request): void
    {
        $data = [];
        foreach ($request->get('attributes') as $key => $value) {
            if (null !== $value) {
                $data[$key] = [
                    'value_id' => $value,
                    'template' => AttributeTemplate::Attribute->value,
                ];
            }
        }
        $product->attributes()->sync($data);
    }

    public static function syncAdditives(Product $product, Request $request): void
    {
        $data = [];
        foreach ($request->get('additives') as $key => $value) {
            if (null !== $value && (\is_array($value) && \count($value) > 0)) {
                $data[$key] = [
                    'template' => AttributeTemplate::Additive->value,
                ];
            }
        }
        $product->additives()->sync($data);
    }

    public static function syncRecommendedProducts(Product $product, Request $request)
    {
        $product->recommendedProducts()->sync(collect($request->get('recommended_products'))->pluck('id')->toArray());
    }
}
