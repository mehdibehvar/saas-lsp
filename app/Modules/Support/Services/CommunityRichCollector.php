<?php

namespace App\Modules\Support\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Modules\Support\DTOs\CommunityBestTopicsDto;
use App\Modules\Support\DTOs\CommunityBestUsersDto;
use App\Modules\Support\DTOs\CommunityFindDto;
use App\Modules\Support\DTOs\CommunityListDto;
use App\Modules\Support\DTOs\CommunityRandomUsersDto;
use App\Modules\Support\DTOs\CommunityTopicsDto;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\CommunityTopicOrder;
use App\Modules\Support\Http\Filters\CommunitiesFilter;
use App\Modules\Support\Http\Resources\Api\V1\BestUsersResource;
use App\Modules\Support\Http\Resources\TopicResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommunityRichCollector extends RichCollector
{
    public function find(Request $request, CommunityFindDto $communityFindDto)
    {
        $community = Community::query()
            ->withCount('topics')
            ->with(['children'])
            ->where('id', $communityFindDto->getId())
            ->orWhere('slug', $communityFindDto->getId())
            ->first();

        if (!$community) {
            $this->data['find'] = [];
            return;
        }

        $this->data['find'] = $community?->toArray() ?? [];
    }

    public function activeStudentsCount(Request $request): void
    {
        $this->data['active_students_count'] = DB::table('support_topics')
            ->join('support_communities', 'support_topics.community_id', '=', 'support_communities.id')
            ->join('support_replies', 'support_topics.id', '=', 'support_replies.topic_id')
            ->groupBy('support_replies.replier_id')
            ->count('support_replies.replier_id');
    }

    public function topicsCount(Request $request): void
    {
        $this->data['topics_count'] = Topic::count();
    }

    public function communitiesCount(Request $request): void
    {
        $this->data['communities_count'] = Community::count();
    }

    public function list(Request $request, CommunityListDto $communityListDto): void
    {
        $withCount = $communityListDto->getWithCount();
        if (!in_array('children', $withCount)) {
            $withCount[] = 'children';
        }

        $this->data['list'] = (new CommunitiesFilter)
            ->with($communityListDto->getWith())
            ->withCount($withCount)
            ->search($communityListDto->getSearchKey())
            ->cloneQuery()
            ->orderByDesc('children_count')
            ->get()
            ->toArray();
    }

    public function topics(Request $request, CommunityTopicsDto $communityTopicsDto)
    {
        $community = Community::query()
            ->where('id', $communityTopicsDto->getId())
            ->orWhere('slug', $communityTopicsDto->getId())
            ->first();

        if (!$community) {
            $this->data['topics'] = [];
            return;
        }

        $communityChildren = $community->children?->pluck('id')->toArray();
        $communitiesId = [];
        if (empty($community) or !is_null($communityChildren)) {
            $communitiesId = array_merge($communityChildren, [$community->id]);
        }

        $topics = Topic::with(['creator', 'community', 'lastReplier', 'resolver'])
            ->whereIn('community_id', $communitiesId);

        $topics = match ($communityTopicsDto->getFilterBy()) {
            CommunityTopicOrder::MostControversial->value => $topics->join('support_replies', 'support_replies.topic_id', '=', 'support_topics.id')
                ->selectRaw('support_topics.*, count(support_replies.topic_id) as topic_replies_count')
                ->orderByDesc('topic_replies_count')
                ->groupBy('support_topics.id'),
            CommunityTopicOrder::NoReplies->value => $topics
                ->where('reply_count', 0)
                ->orderByDesc('created_at'),
            default => $topics
                ->orderByRaw('GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC'),
        };

        $topics = $topics->paginate($communityTopicsDto->getPerPage(), ['*'], 'page', $communityTopicsDto->getPage());

        TopicResourceCollection::collection($topics);

        $this->data['topics'] = $topics->toArray();
    }

    public function bestUsers(Request $request, CommunityBestUsersDto $communityBestUsersDto)
    {
        $community = Community::query()
            ->where('id', $communityBestUsersDto->getId())
            ->orWhere('slug', $communityBestUsersDto->getId())
            ->first();

        if (!$community) {
            $this->data['best_users'] = [];
            return;
        }

        $bestParticipants = DB::table('support_topics')
            ->join('support_replies', 'support_replies.topic_id', '=', 'support_topics.id')
            ->join('users', 'users.id', '=', 'support_replies.replier_id')
            ->where('support_topics.community_id', '=', $community->id)
            ->where('support_replies.is_verified', '=', 1)
            ->selectRaw('support_replies.replier_id as user_id, support_replies.is_verified, support_replies.likes, users.avatar_url, users.real_name, users.display_name, count(support_replies.replier_id) as support_replier_count')
            ->groupBy('support_replies.replier_id', 'support_replies.is_verified', 'support_replies.likes', 'users.avatar_url', 'users.real_name', 'users.display_name')
            ->orderByDesc('support_replier_count')
            ->take(5)
            ->get();

        $this->data['best_users'] = BestUsersResource::collection($bestParticipants)->toArray($request);
    }

    public function bestTopics(Request $request, CommunityBestTopicsDto $communityBestTopicsDto)
    {
        $community = Community::query()
            ->where('id', $communityBestTopicsDto->getId())
            ->orWhere('slug', $communityBestTopicsDto->getId())
            ->first();
        if (!$community) {
            $this->data['best_topics'] = [];
            return;
        }

        $topics = Topic::with(['replies'])
            ->withCount(['replies'])
            ->where('community_id', $community->id)
            ->orderByDesc('replies_count')
            ->take(5)
            ->get();

        $topics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        $this->data['best_topics'] = $topics->toArray();
    }

    public function randomUsers(Request $request, CommunityRandomUsersDto $communityRandomUsersDto): void
    {
        $this->data['random_users'] = Reply::query()
            ->join('support_topics', 'support_topics.id', '=', 'support_replies.topic_id')
            ->join('users', 'users.id', '=', 'support_replies.replier_id')
            ->selectRaw('users.real_name, users.display_name, users.avatar_url, users.slug')
            ->whereNotNull('support_topics.community_id')
            ->whereNotNull('users.avatar_url')
            ->inRandomOrder()
            ->take($communityRandomUsersDto->getUsersCount())
            ->groupBy('users.id')
            ->get()
            ->toArray();
    }

    public function participantsCount(Request $request)
    {
        $repliesCount = (int)Reply::query()
            ->select(['replier_id'])
            ->groupBy('replier_id')
            ->get()
            ->count();

        $creatorCount = (int)Topic::query()
            ->select(['creator_id'])
            ->groupBy('creator_id')
            ->get()
            ->count();

        $this->data['participants_count'] = $repliesCount + $creatorCount;
    }

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return match ($methodName) {
            'list' => CommunityListDto::arguments($requestData),
            'find' => CommunityFindDto::arguments($requestData),
            'topics' => CommunityTopicsDto::arguments($requestData),
            'bestUsers' => CommunityBestUsersDto::arguments($requestData),
            'bestTopics' => CommunityBestTopicsDto::arguments($requestData),
            'randomUsers' => CommunityRandomUsersDto::arguments($requestData),
            default => null,
        };
    }
}
