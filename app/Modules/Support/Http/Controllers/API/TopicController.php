<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\TopicsFilter;
use App\Modules\Support\Services\TopicRichCollector;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    private TopicRichCollector $topicRichCollector;

    public function __construct()
    {
        $this->topicRichCollector = new TopicRichCollector();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->topicRichCollector->fromRequest($request)->result());
    }

    public function list(Request $request)
    {
        $user = UserService::user();

        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->withCount('replies')
            ->with(['creator', 'attachments', 'community', 'last_replier', 'resolver'])
            ->search($request->get('s'))
            ->entityItem($request->get('entity_type'), $request->get('entity_id'))
            ->creator(User::find($request->get('user_id')))
            ->orderByDesc('created_at')
            ->status($request->get('status'));

        if ($request->get('mine')) {
            $topics = $topics->creator($user);
        }

        $filters = json_decode($request->get('filter') ?? '', true) ?? [];
        $topics = $topics->paginate(((int)$request->get('per_page')) ?? config('pagination.default_per_page'), ['*'], 'page', ($filters['page'] ?? null));

        $topics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        return JsonResponse::success('', $topics->toArray());
    }

    public function find(Request $request, $id)
    {
        $topicsFilter = new TopicsFilter();
        $topic = $topicsFilter
            ->withCount('replies')
            ->with(['creator', 'attachments', 'community', 'last_replier', 'resolver'])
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
        $relatedTopics = Topic::query()
            ->where('community_id', $topic->community_id)
            ->where('id', '!=', $topic->id)
            ->take(5)->get();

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
