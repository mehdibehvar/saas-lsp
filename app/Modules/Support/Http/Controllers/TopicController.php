<?php

namespace App\Modules\Support\Http\Controllers;

use App\Modules\Support\Events\TopicDisliked;
use App\Modules\Support\Events\TopicLiked;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\Like\StoreLike;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use App\Modules\Support\Events\TopicClosed;
use App\Modules\Support\Events\TopicDeleted;
use Illuminate\Http\Request;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;
use App\Modules\Support\Events\TopicCreated;
use App\Modules\Support\Http\Filters\TopicsFilter;
use App\Modules\Support\Validators\TopicValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;

class TopicController
{
    public function list(Request $request)
    {
        $user = UserService::user();
        $topics = (new TopicsFilter)
            ->status($request->get('status'))
            ->search($request->get('s'))
            ->orderByTeam();

        if ($request->get('me') == 1) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->orderBy('creator_id', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::appView('module.support.topic.list', compact('topics'));
    }

    public function screen(Topic $topic)
    {
        $user = UserService::user();
        $topic->load(['replies', 'entity', 'replies.replier', 'replies.attachments', 'attachments']);

        $topic->addViews();
        if ($user->id == $topic->creator_id) {
            $topic->updateCreatorLastSeen();
        }

        $relatedTopics = Topic::query()
            ->where('id', '!=', $topic->id)
            ->where('entity_type', '=', $topic->entity ? get_class($topic->entity) : null)
            ->where('entity_id', '=', $topic->entity->id ?? null)
            ->select(['id', 'title', 'likes'])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return WebResponse::appView('module.support.topic.screen', compact('topic', 'relatedTopics'));
    }

    public function add()
    {
        return WebResponse::appView('module.support.topic.form');
    }

    public function createOrUpdate(Request $request, Topic $topic)
    {
        $topicValidator = TopicValidator::validateOrFail($request->all());
        $user = UserService::user();
        $data = $topicValidator->only([
                                          'entity_type', 'entity_id', 'title',
                                          'content', 'is_anonymous', 'section',
                                          'title',
                                      ]);

        if (! $topic->exists && isset($data['entity_type'])) {
            $modelData = config('support.model_map.'.$data['entity_type']);
            $entity = $modelData['model']::query()->find($data['entity_id']);
            $topic->entity()->associate($entity);
        }

        if (! $topic->exists) {
            $topic->creator()->associate($user);
        }
        $topic->title = $data['title'];
        $topic->content = $data['content'];
        $topic->status = TopicStatus::OPENED;
        $topic->is_anonymous = (bool) ($data['is_anonymous'] ?? null);
        $topic->section = $data['section'] ?? TopicSection::TICKETING;
        $topic->created_at = now();
        $topic->save();

        $fileData = json_decode($request->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData, $data['title']);
        if ($attachment instanceof Attachment) {
            $topic->attachments()->save($attachment);
        }

        event(new TopicCreated($topic, $user));

        return JsonResponse::success('تاپیک با موفقیت ذخیره شد');
    }

    public function delete(Topic $topic)
    {
        $topic->delete();

        event(new TopicDeleted($topic, UserService::user()));

        return JsonResponse::success("تاپیک $topic->title حذف شد.");
    }

    public function close(Topic $topic)
    {
        $user = UserService::user();
        $topic->close($user)->save();

        event(new TopicClosed($topic, $user));

        return JsonResponse::success('تاپیک با موفقیت بسته شد.');
    }

    public function like(Topic $topic)
    {
        $user = UserService::user();
        $isLiked = StoreLike::store($user, $topic);
        $html = WebResponse::view(
            'AppComponent::like',
            ['entity' => $topic, 'route' => route('support.topic.like', $topic->id)]
        )->render();

        $isLiked ? event(new TopicLiked($topic, $user)) : event(new TopicDisliked($topic, $user));

        return JsonResponse::success('', ['html' => $html]);
    }
}
