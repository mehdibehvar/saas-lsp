<?php

namespace App\Modules\Shop\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductSearchResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'slug',
            ''
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
