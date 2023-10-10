<?php

namespace App\Modules\CMS\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Http\Filters\TermFilter;
use App\Modules\CMS\Enums\PostStatus;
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
            ->byCategory(($data['filters']['by_category'] ?? null))
            ->isFeatured(($data['is_featured'] ?? null))
            ->byType(($data['filters']['type'] ?? null))
            ->byStatus(($data['filters']['status'] ?? null))
            ->queryParams($exceptsColumns);

        if (isset($data['filters']['order-by'])) {
            $posts = $posts->orderBy($data['filters']['order-by'], ($data['filters']['dir'] ?? 'desc'));
        }

        if (isset($data['count']) and is_numeric($data['count'])) {
            $posts = $posts->take($data['count'])->get($columns);
        } else {
            $posts = $posts->paginate($data['per_page'] ?? config('pagination.default_per_page'), $columns, 'page', ($data['page'] ?? 1));
        }

        PostResource::collection($posts);

        $this->data[($data['as'] ?? 'param')] = $posts?->toArray($request) ?? [];
    }

    public function list(Request $request, array $data)
    {
        $postsFilter = (new PostFilter());
        $posts = $postsFilter
            ->with(($data['with'] ?? []))
            ->filter(($data['filter'] ?? []))
            ->queryParams(($data['params'] ?? []))
            ->customOrderBy(($data['order_by'] ?? null))
            ->cloneQuery();

        $posts = $posts->where('status', PostStatus::Published)
            ->paginate($data['per_page'] ?? config('pagination.default_per_page'), ($data['columns'] ?? ['*']));

        PostResource::collection($posts);

        $this->data[($data['as'] ?? 'list')] = $posts?->toArray() ?? [];
    }

    public function categories(Request $request, array $data)
    {
        $terms = (new TermFilter())
            ->with(($data['with'] ?? []))
            ->filter(($data['filter'] ?? []))
            ->queryParams(($data['params'] ?? []))
            ->byType('category')
            ->byModule('cms');

        if (isset($data['order_by'])) {
            $terms = $terms->orderBy('id', $data['order_by']);
        }

        $terms = $terms->get(($data['columns'] ?? ['*']));

        $terms->each(function ($term) {
            $term->posts_count = $term->posts()->where('status', PostStatus::Published)->count();
        });

        $this->data[($data['as'] ?? 'categories')] = $terms->toArray();
    }

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return null;
    }
}
