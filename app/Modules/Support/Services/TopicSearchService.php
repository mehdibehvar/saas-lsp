<?php

namespace App\Modules\Support\Services;

use App\Modules\Support\Http\Filters\TopicsFilter;

class TopicSearchService
{
    public function search(string $searchKey, int $topicPerPage, string $pageName, int $page)
    {
        $columns = [
            'title', 'slug', 'reply_count',
            'created_at', 'resolved_at', 'last_replied_at',
            'resolved_by', 'last_replied_by', 'community_id', 'creator_id',
        ];

        return (new TopicsFilter)
            ->with(['creator', 'community', 'last_replier', 'resolver'])
            ->search($searchKey)
            ->orderByDesc('created_at')
            ->paginate($topicPerPage, $columns, $pageName, $page)
            ->onEachSide(1);
    }
}
