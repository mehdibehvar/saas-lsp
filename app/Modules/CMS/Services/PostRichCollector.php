<?php

namespace App\Modules\CMS\Services;

use App\Core\General\Contracts\RichCollector;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\PostResource;
use Illuminate\Http\Request;

class PostRichCollector extends RichCollector
{
    public function param(Request $request, array $data)
    {
        $exceptsColumns = $request->except(['with', 'per_page', 'page', 'order-by', 'dir', 'count', 'custom_params', 'by_category', 'is_featured', 'route', 'type', 'status']) ?? [];
        $columns = $data['custom_params'] ?? ['*'];
        $posts = (new PostFilter())
            ->with(($data['with'] ?? []))
            ->byCategory($data['filters']['by_category'])
            ->isFeatured($data['is_featured'])
            ->byType($data['filters']['type'])
            ->byStatus($data['filters']['status'])
            ->queryParams($exceptsColumns);

        if (isset($data['filters']['order-by'])) {
            $posts = $posts->orderBy($data['filters']['order-by'], ($data['filters']['dir'] ?? 'desc'));
        }

        if (isset($data['count']) and is_numeric($data['count'])) {
            $posts = $posts->take($data['count'])->get($columns);
        } else {
            $posts = $posts->paginate($data['per_page'] ?? config('pagination.default_per_page'), $columns, 'page', $data['page']);
        }

        PostResource::collection($posts);

        $this->data['param'] = $posts?->toArray($request) ?? [];
    }
}
