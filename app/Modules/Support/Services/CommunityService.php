<?php

namespace App\Modules\Support\Services;

use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\CommunitiesFilter;
use Illuminate\Support\Facades\DB;

class CommunityService
{
    private array $data = [];

    public function activeStudentsCount(): void
    {
        $this->data['active_students_count'] = DB::table('support_topics')
            ->join('support_communities', 'support_topics.community_id', '=', 'support_communities.id')
            ->join('support_replies', 'support_topics.id', '=', 'support_replies.topic_id')
            ->groupBy('support_replies.replier_id')
            ->count('*');
    }

    public function topicsCount(): void
    {
        $this->data['topics_count'] = Topic::count();
    }

    public function communitiesCount(): void
    {
        $this->data['communities_count'] = Community::count();
    }

    public function list($args = []): void
    {
        $this->data['list'] = (new CommunitiesFilter)
            ->with($args['with'] ?? [])
            ->withCount($args['withCount'] ?? [])
            ->search($args['s'] ?? null)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->toArray();
    }

    public function topics()
    {

    }

    public function bestUsers()
    {

    }

    public function randomUsers($args = []): void
    {
        $this->data['random_users'] = Reply::query()
            ->join('support_topics', 'support_topics.id', '=', 'support_replies.topic_id')
            ->join('users', 'users.id', '=', 'support_replies.replier_id')
            ->selectRaw('users.real_name, users.display_name, users.avatar_url, users.slug')
            ->whereNotNull('support_topics.community_id')
            ->whereNotNull('users.avatar_url')
            ->inRandomOrder()
            ->take(($args['users_count'] ?? 5))
            ->groupBy('users.id')
            ->get()
            ->toArray();
    }

    public function result(): array
    {
        return $this->data;
    }
}
