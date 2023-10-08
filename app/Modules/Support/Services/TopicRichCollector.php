<?php

namespace App\Modules\Support\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\TopicsFilter;
use App\Modules\Support\Http\Resources\TopicResourceCollection;
use App\Modules\Support\Validators\TopicWithWhiteListValidator;
use Illuminate\Http\Request;

class TopicRichCollector extends RichCollector
{
    public function list(Request $request, array $data)
    {
        $user = UserService::user();

        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->search(($data['s'] ?? null))
            ->entityItem(($data['entity_type'] ?? null), ($data['entity_id'] ?? null))
            ->creator((isset($data['user_id']) ? User::find($data['user_id']) : null))
            ->status(($data['status'] ?? null));

        if (isset($data['mine'])) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->paginate(((int)$data['per_page']) ?? config('pagination.default_per_page'));


        $topics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        $this->data['list'] = $topics->toArray();
    }

    public function find(Request $request, array $data)
    {
        $validator = TopicWithWhiteListValidator::fromRequest(array_merge($request->all(), $data));
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            throw new \InvalidArgumentException($validator->errorsForApi()[0]);
        }

        $topicsFilter = new TopicsFilter($validator->get('with'));
        $topic = $topicsFilter
            ->cloneQuery()
            ->find($data['id']);

        if (!$topic) {
            throw new \InvalidArgumentException('تاپیک پیدا نشد');
        }

        if (isset($topic->toArray()['replies'])) {
            $teacher = Position::find(9);

            $topic->replies->each(function ($reply) use ($teacher) {
                $replier = Employee::findByUserAndPosition($reply->replier_id, [$teacher->id]);
                if (!$replier) {
                    $reply->from_support = false;
                } else {
                    $reply->from_support = true;
                }
            });
        }

        $this->data['find'] = (new TopicResourceCollection($topic))->toArray($request);
    }

    public function relatedTopics(Request $request, array $data)
    {
        $data['topic'] = $this->findTopic($data);

        $relatedTopics = Topic::query()
            ->where('community_id', $data['topic']->community_id)
            ->where('id', '!=', $data['topic']->id)
            ->take(5)
            ->get();

        $relatedTopics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        $this->data['related_topics'] = $relatedTopics->toArray();
    }

    public function participants(Request $request, array $data)
    {
        $data['topic'] = $this->findTopic($data);

        $participants = $data['topic']
            ->replies()
            ->pluck('replier_id')
            ->unique()
            ->toArray();

        if (!in_array($data['topic']->creator_id, $participants)) {
            $participants[] = $data['topic']->creator_id;
        }

        $participants = User::findMany($participants)->toArray();

        $this->data['participants'] = $participants;
    }

    private function findTopic($data)
    {
        if (is_numeric($data['topic_id'])) {
            $data['topic_id'] = Topic::find($data['topic_id']);
        }

        return $data['topic_id'];
    }
}
