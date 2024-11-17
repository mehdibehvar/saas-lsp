<?php

namespace App\Modules\Support\Services;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Exceptions\LSPInvalidData;
use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\Support\DTOs\TopicListDto;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\TopicsFilter;
use App\Modules\Support\Http\Resources\TopicResourceCollection;
use App\Modules\Support\Validators\TopicWithWhiteListValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopicRichCollector extends RichCollector
{
    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return match ($methodName) {
            'list' => TopicListDto::argument($requestData),
            default => null,
        };
    }

    public function list(Request $request, TopicListDto $data)
    {
        $user = Auth::user();

        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->with($data->getWith())
            ->search($data->getSearchKeyword())
            ->entityItem($data->getEntityType(), $data->getEntityId())
            ->creator(($data->getUserId() ? User::find($data->getUserId()) : null))
            ->orderBy('created_at', 'DESC')
            ->status($data->getStatus());

        if (!is_null($data->getMyTopics())) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->paginate(($data->getPerPage()) ?? config('pagination.default_per_page'), ['*'], 'page', ($data->getFilter()['page'] ?? null));

        TopicResourceCollection::collection($topics);

        $this->data['list'] = $topics->toArray();
    }

    public function find(Request $request, array $data)
    {
        $validator = TopicWithWhiteListValidator::fromRequest(array_merge($request->all(), $data));
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            throw new ValidateException($validator->errorsForApi()[0]);
        }

        $topicsFilter = new TopicsFilter();
        $topic = $topicsFilter
            ->with($validator->get('with'))
            ->cloneQuery()
            ->find($data['id']);

        if (!$topic) {
            throw new LSPInvalidData('تاپیک پیدا نشد');
        }

        foreach ($validator->get('with') as $withItem) {
            if (in_array($withItem, ['resolver', 'lastReplier', 'creator']) && $topic->relationLoaded($withItem) && isset($topic->{$withItem})) {
                $loaded = $topic->{$withItem};
                $loaded->avatar = MediaTransformUtility::handle($loaded, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE);
            }
        }

        if (isset($topic->toArray()['replies'])) {
            $positionsIds = config('hr.allowed_positions_for_from_support');
            $replierIds = $topic->replies->pluck('replier_id')->toArray();
            $employeeIds = $this->getEmployeeIds($replierIds, $positionsIds);

            $topic->replies->each(function ($reply) use ($employeeIds) {
                if (!in_array($reply->replier_id, $employeeIds)) {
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

        if (!in_array($topic->creator_id, $participants) && $topic->is_anonymous && Auth::id() === $topic->creator_id) {
            $participants[] = $topic->creator_id;
        }

        $participants = User::findMany($participants);

        $participants->each(function ($participant) {
            $participant->avatar = MediaTransformUtility::handle($participant, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE);
        });

        $this->data['participants'] = $participants->toArray();
    }

    private function findTopic($data)
    {
        if (is_numeric($data['topic_id'])) {
            $data['topic_id'] = Topic::find($data['topic_id']);
        }

        return $data['topic_id'];
    }

    private function getEmployeeIds(array $replierIds, array $positionsIds): array
    {
        return Employee::query()
            ->whereIn('user_id', $replierIds)
            ->where(function ($query) use ($positionsIds) {
                $query->whereIn('position_id', $positionsIds)
                    ->orWhere(function ($query) use ($positionsIds) {
                        foreach ($positionsIds as $id) {
                            $query->orWhereJsonContains('other_positions', "$id");
                        }
                    });
            })
            ->pluck('user_id')
            ->toArray();
    }
}
