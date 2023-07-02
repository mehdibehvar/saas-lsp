<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\TopicsFilter;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function list(Request $request)
    {
        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->search($request->get('s'))
            ->entityItem(
                $request->get('entity_id'),
                (config('support.model_map.' . $request->get('entity_type'))['model'] ?? null),
            )
            ->creator(User::find($request->get('user_id')))
            ->status($request->get('status'))
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        $topics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        return JsonResponse::success('', [$topics->toArray()]);
    }

    public function find(Request $request, $id)
    {
        $topicsFilter = new TopicsFilter();
        $topic = $topicsFilter
            ->cloneQuery()
            ->find($id);

        if (!$topic) {
            return JsonResponse::notFound('');
        }

        $topic->uri = $topic->uri;

        return JsonResponse::success('', $topic->toArray());
    }

    public function relatedTopics(Request $request, Topic $topic)
    {
        $relatedTopics = Topic::where('community_id', $topic->community_id)->take(5)->get();

        $relatedTopics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        return JsonResponse::success('', $relatedTopics->toArray());
    }

    public function participants(Request $request, Topic $topic)
    {
        $participants = $topic
            ->replies()
            ->pluck('replier_id')
            ->unique()
            ->toArray();

        if (!in_array($topic->creator_id, $participants)) {
            $participants[] = $topic->creator_id;
        }

        $participants = User::findMany($participants)->toArray();

        return JsonResponse::success('', $participants);
    }
}
