<?php

namespace App\Modules\CMS\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\Term\Http\Filters\TermFilter;
use App\Modules\CMS\DTOs\PostListDTO;
use App\Modules\CMS\DTOs\PostParamDTO;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\API\V1\PostResource;
use App\Modules\CMS\Validators\PostParamValidator;
use Illuminate\Http\Request;

class PostRichCollector extends RichCollector
{
    public function param(Request $request, PostParamDTO $postParamDTO)
    {
        $postParamValidator = PostParamValidator::fromRequest($request->all());
        if ($postParamValidator->hasErrors() or $postParamValidator->hasCustomError()) {
            $this->data[$postParamDTO->getResponseKeyAs()] = $postParamValidator->errorsForApi()[0];
            return;
        }

        $exceptsColumns = $request->only(['search', 'byMultipleStatus', 'take', 'customOrderBy']) ?? [];
        $posts = (new PostFilter())
            ->search($postParamDTO->getS())
            ->with($postParamDTO->getWith() + ['user'])
            ->byCategory($postParamDTO->getByCategory())
            ->isFeatured($postParamDTO->getIsFeatured())
            ->byType($postParamDTO->getType())
            ->byStatus($postParamDTO->getStatus())
            ->queryParams($exceptsColumns);

        if (!is_null($postParamDTO->getOrderBy())) {
            $posts = $posts->orderBy($postParamDTO->getOrderBy(), ($postParamDTO->getDir() ?? 'desc'));
        }

        if (is_numeric($postParamDTO->getCount())) {
            $posts = $posts
                ->take($postParamDTO->getCount())
                ->get($postParamDTO->getColumns());
        } else {
            $posts = $posts->paginate(($postParamDTO->getPerPage() ?? config('pagination.default_per_page')), $postParamDTO->getColumns(), 'page', ($postParamDTO->getPage() ?? 1));
        }

        PostResource::collection($posts);

        $this->data[$postParamDTO->getResponseKeyAs()] = $posts?->toArray($request) ?? [];
    }

    public function list(Request $request, PostListDTO $postListDTO)
    {
        $postsFilter = (new PostFilter());
        $posts = $postsFilter
            ->with($postListDTO->getWith() + ['user'])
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
            'param' => PostParamDTO::fromRequest($requestData),
            default => null,
        };
    }
}
