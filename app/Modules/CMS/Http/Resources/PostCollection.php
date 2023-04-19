<?php

namespace App\Modules\CMS\Http\Resources;

use App\Core\General\Contracts\BaseCollection;

class PostCollection extends BaseCollection
{
    public $collects = PostResource::class;

    public function toArray($request)
    {
        $response = [
            'data' => ['data' => $this->collection],
            'success' => true,
            'message' => 'بسم الله قاسم الجبارین',
        ];

        $paginated = $this->resource->toArray();
        if ($this->isPaginated($paginated)) {
            $response['data']['links'] = $this->paginationLinks($paginated);
            $response['data']['meta'] = $this->meta($paginated);
        }

        return $response;
    }
}
