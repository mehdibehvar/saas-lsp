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
            'category_id' => $this->category_id,
            'title_fa' => $this->title_fa,
            'title_en' => $this->title_en,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'long_description' => $this->long_description,
            'recommended_products' => self::collection($this->recommended_products),
            'main_image' => $this->main_image,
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
        $appName = $request->header('APP-NAME');
        if (!is_null($appName)) {
            if ($appName === 'ye_jabe') {
                return [
                    [
                        'id' => 1,
                        'name_fa' => 'تاپر',
                        'name_en' => 'topper',
                        'values' => [
                            [
                                'id' => 1,
                                'name_fa' => 'اسم',
                                'name_en' => 'name'
                            ], [
                                'id' => 2,
                                'name_fa' => 'حروف',
                                'name_en' => 'letter'
                            ],
                            [
                                'id' => 3,
                                'name_fa' => 'اعداد',
                                'name_en' => 'number'
                            ],
                            [
                                'id' => 4,
                                'name_fa' => 'عروسی',
                                'name_en' => 'wedding'
                            ],
                            [
                                'id' => 5,
                                'name_fa' => 'شکل',
                                'name_en' => 'object'
                            ]
                        ],
                    ],
                    [
                        'id' => 2,
                        'name_fa' => 'شمع',
                        'name_en' => 'candle',
                        'values' => [
                            [
                                'id' => 1,
                                'name_fa' => 'اعداد',
                                'name_en' => 'number'
                            ]
                        ],
                    ]
                ];
            }
            return [];
        }
        return [];
    }
}
