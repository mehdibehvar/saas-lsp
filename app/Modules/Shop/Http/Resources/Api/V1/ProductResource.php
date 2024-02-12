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
            'recommended_products' => $this->recommended_products,
            'main_image'           => $this->main_image,
            'images'               => GalleryImageResource::collection($this->whenLoaded('images')),
            'variants'             => VariantResource::collection($this->whenLoaded('variants')),
            'attributes'           => ProductPropertyAttribute::collection($this->whenLoaded('attributes')),
            'additives'            => ProductPropertyAttribute::collection($this->whenLoaded('additives')),
            'created_at'           => $this->created_at->timestamp,
        ];
    }
}
