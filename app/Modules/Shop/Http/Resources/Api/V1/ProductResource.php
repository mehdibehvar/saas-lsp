<?php

namespace App\Modules\Shop\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\ProductPropertyAttribute;
use App\Core\GalleryImage\Http\Resources\Api\V1\GalleryImageResource;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'category_id'=> $this->category_id,
            'title_fa' => $this->title_fa,
            'title_en' => $this->title_en,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'long_description' => $this->long_description,
            'recommended_products' => self::collection($this->recommended_products),
            'images' => GalleryImageResource::collection($this->whenLoaded('images')),
            'variants' => VariantResource::collection($this->whenLoaded('variants')),
            'attributes' => ProductPropertyAttribute::collection($this->whenLoaded('attributes')),
            'additives' => $this->getAdditives($request),
            'created_at' => $this->created_at->timestamp,
        ];
    }

    private function getAdditives(Request $request)
    {
        // TODO:Ask about a dedicated key for each project
        $appName = $request->header('app_name');
        if (!is_null($appName)) {
            if ($appName === 'lux_cake') {
                return [
                    'filling' => [
                        [
                            'id' => 1,
                            'title_fa' => 'کاکائویی',
                            'title_en' => 'Cocoa'
                        ], [
                            'id' => 2,
                            'title_fa' => 'گردویی',
                            'title_en' => 'Walnut'
                        ]
                    ],
                ];
            }
            return [];
        }
        return [];
    }
}
