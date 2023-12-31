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

namespace App\Modules\Shop\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\ProductPropertyAttribute;
use App\Core\GalleryImage\Http\Resources\Api\V1\GalleryImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                   => $this->id,
            'category_id'          => $this->category_id,
            'title_fa'             => $this->title_fa,
            'title_en'             => $this->title_en,
            'slug'                 => $this->slug,
            'short_description'    => $this->short_description,
            'long_description'     => $this->long_description,
            'recommended_products' => self::collection($this->recommended_products),
            'main_image'           => $this->main_image,
            'images'               => GalleryImageResource::collection($this->whenLoaded('images')),
            'variants'             => VariantResource::collection($this->whenLoaded('variants')),
            'attributes'           => ProductPropertyAttribute::collection($this->whenLoaded('attributes')),
            'additives'            => $this->getAdditives($request),
            'created_at'           => $this->created_at->timestamp,
        ];
    }

    private function getAdditives(Request $request): array
    {
        $appName = $request->header('APP-NAME');
        // TODO:Ask about a dedicated key for each project
        if ('ye_jabe' === $appName) {
            return $this->getYeJabeAdditives();
        }

        return [];
    }

    private function getYeJabeAdditives(): array
    {
        return [
            $this->createAdditive(1, 'تاپر', 'topper', [
                $this->createAdditiveValue(1, 'اسم', 'name'),
                $this->createAdditiveValue(2, 'حروف', 'letter'),
                $this->createAdditiveValue(3, 'اعداد', 'number'),
                $this->createAdditiveValue(4, 'عروسی', 'wedding'),
                $this->createAdditiveValue(5, 'شکل', 'object'),
            ]),
            $this->createAdditive(2, 'شمع', 'candle', [
                $this->createAdditiveValue(1, 'اعداد', 'number'),
            ]),
        ];
    }

    private function createAdditive(int $itemId, string $nameFa, string $nameEn, array $values): array
    {
        return [
            'id'      => $itemId,
            'name_fa' => $nameFa,
            'name_en' => $nameEn,
            'values'  => $values,
        ];
    }

    private function createAdditiveValue(int $itemId, string $nameFa, string $nameEn): array
    {
        return [
            'id'      => $itemId,
            'name_fa' => $nameFa,
            'name_en' => $nameEn,
        ];
    }
}
