<?php

namespace App\Modules\CMS\Services;

use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;

class PostSearchService
{
    public function search(string $searchKey, int $topicPerPage, string $pageName, int $page)
    {
        return (new PostFilter)
            ->with('mainCategories')
            ->search($searchKey)
            ->byStatus(PostStatus::Published->value)
            ->orderByDesc('published_at')
            ->paginate(
                $topicPerPage,
                ['id', 'title', 'slug', 'thumbnail', 'published_at', 'meta'],
                $pageName,
                $page
            );
    }
}
