<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\CommunityTopicOrder;
use App\Modules\Support\Http\Filters\CommunitiesFilter;
use App\Modules\Support\Services\CommunityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    public function rich(Request $request)
    {
        $communityService = new CommunityService();

        $methods = $request->get('methods');

        if (is_null($methods)) {
            return JsonResponse::notFound('هیچ متدی انتخاب نشده است');
        }

        foreach ($methods as $methodName => $methodArgs) {
            if (method_exists($communityService, Str::camel($methodArgs))) {
                $communityService->{Str::camel($methodArgs)}();
            }

            if (method_exists($communityService, Str::camel($methodName))) {
                $communityService->{Str::camel($methodName)}(json_decode($methodArgs, true));
            }
        }

        return JsonResponse::success('', $communityService->result());
    }

    public function list(Request $request)
    {
        $communities = (new CommunitiesFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'DESC')
            ->get()
            ->toArray();

        return JsonResponse::success('', $communities);
    }

    public function find(Request $request, $id)
    {
        $community = Community::query()->where('id', $id)->orWhere('slug', $id)->first();
        if (!$community) {
            return JsonResponse::notFound('');
        }

        $community = Community::query()
            ->withCount('topics')
            ->with(['children'])
            ->where('id', $id)
            ->orWhere('slug', $id)
            ->first();

        return JsonResponse::success('', ($community?->toArray() ?? []));
    }

    public function stats(Request $request)
    {
        $activeStudents = DB::table('support_topics')
            ->join('support_communities', 'support_topics.community_id', '=', 'support_communities.id')
            ->join('support_replies', 'support_topics.id', '=', 'support_replies.topic_id')
            ->groupBy('support_replies.replier_id')
            ->count('*');

        $topicsCount = Topic::count();
        $communityCount = Community::count();

        return JsonResponse::success('', [
            'active_students' => $activeStudents,
            'topics_count' => $topicsCount,
            'community_count' => $communityCount,
        ]);
    }

    public function topics(Request $request, $id)
    {
        $community = Community::query()->where('id', $id)->orWhere('slug', $id)->first();
        if (!$community) {
            return JsonResponse::notFound('');
        }

        $communityChildren = $community->children?->pluck('id')->toArray();
        $communitiesId = [];
        if (empty($community) or !is_null($communityChildren)) {
            $communitiesId = array_merge($communityChildren, [$community->id]);
        }

        $topics = Topic::with(['creator', 'community', 'last_replier', 'resolver'])
            ->whereIn('community_id', $communitiesId);

        if (CommunityTopicOrder::Newest->value == $request->get('filter_by')) {
            $topics = $topics
                ->orderByDesc('created_at')
                ->paginate(($request->get('per_page') ?? config('pagination.default_per_page')), ['*'], 'page', $request->get('page'));
        } elseif (CommunityTopicOrder::MostControversial->value == $request->get('filter_by')) {

            $topics = $topics->join('support_replies', 'support_replies.topic_id', '=', 'support_topics.id')
                ->selectRaw('support_topics.*, count(support_replies.topic_id) as topic_replies_count')
                ->orderByDesc('topic_replies_count')
                ->groupBy('support_topics.id')
                ->paginate(($request->get('per_page') ?? config('pagination.default_per_page')), ['*'], 'page', $request->get('page'));

        } elseif (CommunityTopicOrder::NoReplies->value == $request->get('filter_by')) {
            $topics = $topics->join('support_replies', 'support_replies.topic_id', '=', 'support_topics.id')
                ->selectRaw('support_topics.*, count(support_replies.topic_id) as topic_replies_count')
                ->orderBy('topic_replies_count')
                ->groupBy('support_topics.id')
                ->paginate(($request->get('per_page') ?? config('pagination.default_per_page')), ['*'], 'page', $request->get('page'));
        } else {
            $topics = $topics
                ->orderByDesc('created_at')
                ->paginate(($request->get('per_page') ?? config('pagination.default_per_page')), ['*'], 'page', $request->get('page'));
        }

        $topics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        return JsonResponse::success('', $topics->toArray());
    }

    public function bestUsers(Request $request, $id)
    {
        $community = Community::query()->where('id', $id)->orWhere('slug', $id)->first();
        if (!$community) {
            return JsonResponse::notFound('');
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

        return JsonResponse::success('', $bestParticipants->toArray());
    }

    public function bestTopics(Request $request, $id)
    {
        $community = Community::query()->where('id', $id)->orWhere('slug', $id)->first();
        if (!$community) {
            return JsonResponse::notFound('');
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

        return JsonResponse::success('', $topics->toArray());
    }

    public function randomUsers(Request $request)
    {
        $randomActiveCommunityUsers = Reply::query()
            ->join('support_topics', 'support_topics.id', '=', 'support_replies.topic_id')
            ->join('users', 'users.id', '=', 'support_replies.replier_id')
            ->selectRaw('users.real_name, users.display_name, users.avatar_url, users.slug')
            ->whereNotNull('support_topics.community_id')
            ->whereNotNull('users.avatar_url')
            ->inRandomOrder()
            ->take(($request->get('users_count') ?? 5))
            ->groupBy('users.id')
            ->get()
            ->toArray();

        return JsonResponse::success('', $randomActiveCommunityUsers);
    }
}
