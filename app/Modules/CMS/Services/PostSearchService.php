<?php

namespace App\Modules\CMS\Services;

use App\Core\General\Contracts\GloballySearch;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;

class PostSearchService extends GloballySearch
{
    public function search(string $searchKey)
    {
        $columns = ['id', 'title', 'slug', 'thumbnail', 'published_at', 'meta'];

        return (new PostFilter)
            ->with(['mainCategory'])
            ->search($searchKey)
            ->byStatus(PostStatus::Published->value)
            ->orderByDesc('published_at')
            ->paginate($this->perPage(), $columns, $this->pageName(), $this->page())
            ->onEachSide(1);
    }
}
