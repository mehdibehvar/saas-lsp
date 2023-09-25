<?php

namespace App\Modules\Calendar\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\ProductPropertyAttribute;
use App\Core\GalleryImage\Http\Resources\Api\V1\GalleryImageResource;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Resources\Json\JsonResource;

class OccasionResource extends JsonResource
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
            'title' => $this->title,
            /*  'title_fa' => $this->title_fa,
              'title_en' => $this->title_en,
              'slug' => $this->slug,
              'short_description' => $this->short_description,
              'long_description' => $this->long_description,
              'recommended_products' => self::collection($this->recommended_products),
              'images' => GalleryImageResource::collection($this->whenLoaded('images')),
              'variants' => VariantResource::collection($this->whenLoaded('variants')),
              'attributes' => ProductPropertyAttribute::collection($this->whenLoaded('attributes')),
              'created_at' => $this->created_at->timestamp,*/
        ];
    }
}
