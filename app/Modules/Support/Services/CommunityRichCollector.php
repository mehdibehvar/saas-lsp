<?php

namespace App\Modules\Support\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\General\Utilities\OrNull;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Modules\Support\DTOs\CommunityBestTopicsDto;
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
    public function find(Request $request, array $data)
    {
        $community = Community::query()
            ->withCount('topics')
            ->with(['children', 'parent.parent'])
            ->where('id', $data['id'])
            ->orWhere('slug', $data['id'])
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

    public function list(Request $request): void
    {
        $withCount = $request->get('withCount', []);
        if (!in_array('children', $withCount)) {
            $withCount[] = 'children';
        }

        $this->data['list'] = (new CommunitiesFilter)
            ->with($request->get('with', []))
            ->withCount($withCount)
            ->search($request->get('s'))
            ->cloneQuery()
            ->orderByDesc('children_count')
            ->get()
            ->toArray();
    }

    public function topics(Request $request, array $data)
    {
        $community = Community::query()
            ->where('id', $data['id'])
            ->orWhere('slug', $data['id'])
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

        $topics = Topic::with([
            'media',
            'creator',
            'community',
            'lastReplier',
            'resolver',
            'creator.media',
            'community.media',
            'lastReplier.media',
            'resolver.media',
        ])
            ->whereIn('community_id', $communitiesId);

        $topics = match (($data['filter_by'] ?? null)) {
            CommunityTopicOrder::MostControversial->value => $topics
                ->join('support_replies', 'support_replies.topic_id', '=', 'support_topics.id')
                ->selectRaw('support_topics.*, count(support_replies.topic_id) as topic_replies_count')
                ->orderByDesc('topic_replies_count')
                ->groupBy('support_topics.id'),
            CommunityTopicOrder::NoReplies->value => $topics
                ->where('reply_count', 0)
                ->orderByDesc('created_at'),
            default => $topics
                ->orderByRaw('GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC'),
        };

        $topics = $topics->paginate(
            ($data['per_page'] ?? config('pagination.default_per_page')),
            ['*'],
            'page',
            (int)($data['page'] ?? 1)
        );

        TopicResourceCollection::collection($topics);

        $this->data['topics'] = $topics->toArray();
    }

    public function bestUsers(Request $request, array $data)
    {
        $community = Community::query()
            ->where('id', $data['id'])
            ->orWhere('slug', $data['id'])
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
            ->selectRaw('support_replies.replier_id as user_id, support_replies.is_verified, support_replies.likes,  users.real_name, users.display_name, count(support_replies.replier_id) as support_replier_count')
            ->groupBy('support_replies.replier_id', 'support_replies.is_verified', 'support_replies.likes',  'users.real_name', 'users.display_name')
            ->orderByDesc('support_replier_count')
            ->take(5)
            ->get();

        $this->data['best_users'] = BestUsersResource::collection($bestParticipants)->toArray($request);
    }

    public function bestTopics(Request $request, CommunityBestTopicsDto $communityBestTopicsDto)
    {
        $communityId = $communityBestTopicsDto->getId();
        $communitySlug = $communityBestTopicsDto->getSlug();
        if (null === $communityId && null === $communitySlug) {
            $this->data['best_topics'] = [];
            return;
        }
        $community = null !== $communityId
            ? Community::query()->find($communityId)
            : Community::query()->where('slug', '=', $communitySlug)->first();
        if (!$community) {
            $this->data['best_topics'] = [];
            return;
        }

        $topics = Topic::with([
            'media',
            'replies',
            'replies.media'
        ])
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

    public function randomUsers(Request $request): void
    {
        $this->data['random_users'] = Reply::query()
            ->select(['replier_id'])
//            ->join('support_topics', 'support_topics.id', '=', 'support_replies.topic_id')
//            ->join('users', 'users.id', '=', 'support_replies.replier_id')
//            ->selectRaw('users.real_name, users.display_name, users.slug')
//            ->whereNotNull('support_topics.community_id')
            ->whereHas('topic.community')
            ->whereHas('replier.media', function ($query) {
                    $query->where('collection_name', MediaCollectionEnum::AVATAR);
            })
            ->inRandomOrder()
            ->take($request->get('users_count', config('support.default_community_users_count')))
            ->groupBy('replier_id')
            ->get()
            ->map(function ($reply) {
                return [
                    'real_name' => $reply->replier->real_name,
                    'display_name' => $reply->replier->display_name,
                    'slug' => $reply->replier->slug,
                    'avatar' => MediaTransformUtility::handle($reply->replier, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE),
                ];
            });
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
        $idOrSlug = $requestData['id'] ?? null;
        $id = is_numeric($idOrSlug) ? $idOrSlug : null;
        $slug = !is_numeric($idOrSlug) ? $idOrSlug : null;

        return match ($methodName) {
            'bestTopics' => (new CommunityBestTopicsDto)
                ->setId(OrNull::intOrNull($id))
                ->setSlug(OrNull::stringOrNull($slug)),
            default => null,
        };
    }
}
