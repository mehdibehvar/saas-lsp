<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerContentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title'=> $this->title,
            'subtitle'=> $this->subtitle,
            'desktop_image_url'=> $this->desktop_image_url,
            'mobile_image_url'=> $this->mobile_image_url,
            'link'=> $this->link,
            'color'=> $this->color,
            'bg_pattern'=> $this->bg_pattern,
        ];
    }
}
