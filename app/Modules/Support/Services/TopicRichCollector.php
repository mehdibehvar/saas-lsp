<?php

namespace App\Modules\Support\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\Support\DTOs\TopicListDto;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\TopicsFilter;
use App\Modules\Support\Http\Resources\TopicResourceCollection;
use App\Modules\Support\Validators\TopicWithWhiteListValidator;
use Illuminate\Http\Request;

class TopicRichCollector extends RichCollector
{
    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return match ($methodName) {
            'list' => TopicListDto::fromRequest($requestData),
            default => null,
        };
    }

    public function list(Request $request, TopicListDto $data)
    {
        $user = UserService::user();

        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->search(($data['s'] ?? null))
            ->entityItem(($data['entity_type'] ?? null), ($data['entity_id'] ?? null))
            ->creator((isset($data['user_id']) ? User::find($data['user_id']) : null))
            ->orderBy('created_at', 'DESC')
            ->status(($data['status'] ?? null));

        if (isset($data['mine'])) {
            $topics = $topics->creator($user);
        }

        $filters = json_decode($data['filter'] ?? '', true) ?? [];
        $topics = $topics->paginate(((int)$data['per_page']) ?? config('pagination.default_per_page'), ['*'], 'page', ($filters['page'] ?? null));

        TopicResourceCollection::collection($topics);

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
            $positionsIds = config('hr.allowed_positions_for_from_support');

            $topic->replies->each(function ($reply) use ($positionsIds) {
                $replier = Employee::findByUserAndPosition($reply->replier_id, $positionsIds);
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

        $this->data['related_topics'] = TopicResourceCollection::collection($relatedTopics)->toArray($request);
    }

    public function participants(Request $request, array $data)
    {
        /*** @var Topic $topic ** */
        $topic = $this->findTopic($data);

        $participants = $topic
            ->replies()
            ->pluck('replier_id')
            ->unique()
            ->toArray();

        if (!in_array($topic->creator_id, $participants)) {
            $participants[] = $topic->creator_id;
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
