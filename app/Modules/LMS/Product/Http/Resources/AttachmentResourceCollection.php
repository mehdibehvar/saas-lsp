<?php

namespace App\Modules\LMS\Product\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AttachmentResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        $data = $this->resource->toArray();

        $data['full_url'] = Storage::url($data['url']);

        return $data;
    }
}
