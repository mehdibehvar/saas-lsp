<?php

namespace App\Modules\Support\Services;

use App\Core\General\Contracts\GloballySearch;
use App\Modules\Support\Http\Filters\TopicsFilter;

class TopicSearchService extends GloballySearch
{
    public function search(string $searchKey)
    {
        $columns = [
            'id', 'title', 'slug', 'reply_count',
            'created_at', 'resolved_at', 'last_replied_at',
            'resolved_by', 'last_replied_by', 'community_id', 'creator_id',
        ];

        return (new TopicsFilter)
            ->with(['creator', 'community', 'last_replier', 'resolver'])
            ->search($searchKey)
            ->orderByDesc('created_at')
            ->paginate($this->perPage(), $columns, $this->pageName(), $this->page())
            ->onEachSide(1);
    }
}
