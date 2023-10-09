<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Support\Entities\Topic;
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
        $this->topicRichCollector->list($request, [
            's' => $request->get('s'),
            'entity_type' => $request->get('entity_type'),
            'entity_id' => $request->get('entity_id'),
            'user_id' => $request->get('user_id'),
            'status' => $request->get('status'),
            'mine' => $request->get('mine'),
            'filter' => $request->get('filter'),
            'per_page' => $request->get('per_page'),
        ]);

        return JsonResponse::success('', $this->topicRichCollector->result('list'));
    }

    public function find(Request $request, $id)
    {
        try {
            $this->topicRichCollector->find($request, [
                'id' => $id,
            ]);
        } catch (\InvalidArgumentException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('', $this->topicRichCollector->result('find'));
    }

    public function relatedTopics(Request $request, Topic $topic)
    {
        $this->topicRichCollector->relatedTopics($request, [
            'topic_id' => $topic->id,
        ]);

        return JsonResponse::success('', $this->topicRichCollector->result('related_topics'));
    }

    public function participants(Request $request, Topic $topic)
    {
        $this->topicRichCollector->participants($request, [
            'topic_id' => $topic->id
        ]);

        return JsonResponse::success('', $this->topicRichCollector->result('participants'));
    }
}
