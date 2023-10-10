<?php

namespace App\Modules\CMS\Services;

use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;

class PostSearchService
{
    public function search(string $searchKey, int $topicPerPage, string $pageName, int $page)
    {
        $columns = ['id', 'title', 'slug', 'thumbnail', 'published_at', 'meta'];

        return (new PostFilter)
            ->with('mainCategories')
            ->search($searchKey)
            ->byStatus(PostStatus::Published->value)
            ->orderByDesc('published_at')
            ->paginate($topicPerPage, $columns, $pageName, $page)
            ->onEachSide(1);
    }
}
