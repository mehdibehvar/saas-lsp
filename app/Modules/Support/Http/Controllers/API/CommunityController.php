<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\CommunitiesFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommunityController extends Controller
{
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
        if (is_null($community->parent_id)) {
            $community = Community::query()
                ->withCount('topics')
                ->with(['children']) //  'topics'
                ->where('id', $id)
                ->orWhere('slug', $id)
                ->first();
        } else {
            $community = Community::query()
                ->withCount('topics')
//                ->with(['topics'])
                ->where('id', $id)
                ->orWhere('slug', $id)
                ->first();
        }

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
            ->whereIn('community_id', $communitiesId)
            ->orderByDesc('created_at')
            ->paginate(($request->get('per_page') ?? config('pagination.default_per_page')), ['*'], 'page', $request->get('page'));


        return JsonResponse::success('', $topics->toArray());
    }

}
