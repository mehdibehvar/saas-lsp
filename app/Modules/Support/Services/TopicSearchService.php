<?php

namespace App\Modules\Support\Services;

use App\Modules\Support\Http\Filters\TopicsFilter;

class TopicSearchService
{
    public function search(string $searchKey, int $topicPerPage)
    {
        return (new TopicsFilter)
            ->with(['creator', 'community', 'last_replier', 'resolver'])
            ->search($searchKey)
            ->orderByDesc('created_at')
            ->paginate($topicPerPage);
    }
}
