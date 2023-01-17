<?php

namespace Modules\OKB\Http\Controllers;

use App\Core\EntityCustomTypes\Entities\EntityCustomType;
use App\Core\User\Facades\UserService;
use App\Services\Like\StoreLike;
use App\Services\ResponseFactory\WebResponse;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use Modules\OKB\Entities\OKBTopic;
use Modules\OKB\Enums\Subject;
use Modules\OKB\Enums\TopicStatus;
use Modules\OKB\Http\Filters\OKBTopicsFilter;
use Modules\OKB\Validators\OKBTopicValidator;
use App\Services\ResponseFactory\JsonResponse;

class OKBTopicController
{
    public function list(Request $request)
    {
        $user = UserService::user();
        $customTypes = EntityCustomType::query()
            ->where('entity', '=', OKBTopic::class)
            ->get();
        $topics = (new OKBTopicsFilter($customTypes))
            ->search($request->get('s'))
            ->type($request->get('type'));

        if ($request->get('me') == 1) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->orderBy('creator_id', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::appView('module.okb.topic.list', compact('topics', 'customTypes'));
    }

    public function screen(OKBTopic $topic)
    {
        $topic->load(['replies', 'entity', 'replies.replier', 'replies.attachments', 'attachments']);
        $topic->addViews();

        $relatedTopics = OKBTopic::query()
            ->where('id', '!=', $topic->id)
            ->where('entity_type', '=', $topic->entity ? get_class($topic->entity) : null)
            ->where('entity_id', '=', $topic->entity->id ?? null)
            ->select(['id', 'title', 'likes'])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return WebResponse::appView('module.okb.topic.screen', compact('topic', 'relatedTopics'));
    }

    public function add()
    {
        $customTypes = EntityCustomType::query()
            ->where('entity', '=', OKBTopic::class)
            ->get();

        return WebResponse::appView('module.okb.topic.form', compact('customTypes'));
    }

    public function createOrUpdate(Request $request, OKBTopic $topic)
    {
        $topicValidator = OKBTopicValidator::validateOrFail($request->all());
        $user = UserService::user();

        if ($topic->exists) {
            $entity = $topic->entity;
        } else {
            $modelData = config('support.model_map.'.$topicValidator->get('entity_type'));
            $entity = $modelData['model']::query()->find($topicValidator->get('entity_id'));
            $topic = new OKBTopic;
            $topic->creator()->associate($user);
            $topic->entity()->associate($entity);
        }

        $topic->custom_type_id = $topicValidator->get('custom_type');
        $topic->title = $topicValidator->get('title');
        $topic->content = $topicValidator->get('content');
        $topic->is_public = $topicValidator->get('is_public') ?? 0;
        $topic->created_at = now();
        $topic->save();

        $fileData = json_decode($request->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData, $topicValidator->get('title'));
        if ($attachment instanceof Attachment) {
            $topic->attachments()->save($attachment);
        }

        return JsonResponse::success('تاپیک با موفقیت ذخیره شد');
    }

    public function delete(OKBTopic $topic)
    {
        $topic->delete();

        return JsonResponse::success("تاپیک $topic->title حذف شد.");
    }

    public function close(OKBTopic $topic)
    {
        $user = UserService::user();
        $topic->close($user)->save();

        return JsonResponse::success('تاپیک با موفقیت بسته شد.');
    }

    public function like(OKBTopic $topic)
    {
        $user = UserService::user();
        StoreLike::store($user, $topic);
        $html = WebResponse::view(
            'AppComponent::like',
            ['entity' => $topic, 'route' => route('okb.topic.like', $topic->id)]
        )->render();

        return response()->json($html);
    }
}
