<?php

namespace App\Modules\CMS\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\Term\Http\Filters\TermFilter;
use App\Modules\CMS\DTOs\PostListDTO;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\API\V1\PostResource;
use Illuminate\Http\Request;

class PostRichCollector extends RichCollector
{
    public function param(Request $request, array $data)
    {
        $exceptsColumns = $request->except(['with', 'per_page', 'page', 'order-by', 'dir', 'count', 'custom_params', 'by_category', 'is_featured', 'route', 'type', 'status']) ?? [];
        $columns = $data['custom_params'] ?? ['*'];
        $posts = (new PostFilter())
            ->search(($data['s'] ?? null))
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

    public function list(Request $request, PostListDTO $postListDTO)
    {
        $postsFilter = (new PostFilter());
        $posts = $postsFilter
            ->with($postListDTO->getWith())
            ->filter($postListDTO->getFilter())
            ->queryParams($postListDTO->getParams())
            ->customOrderBy($postListDTO->getOrderBy())
            ->cloneQuery();

        $posts = $posts->where('status', PostStatus::Published)
            ->paginate($postListDTO->getPerPage() ?? config('pagination.default_per_page'), $postListDTO->getColumns());

        PostResource::collection($posts);

        $this->data[$postListDTO->getAs()] = $posts?->toArray() ?? [];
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
        //TODO: All the method in this rich collector should accept dto instead of array data, then the default null must be deleted
        return match ($methodName) {
            'list' => PostListDTO::fromRequest($requestData),
            default => null,
        };
    }
}
