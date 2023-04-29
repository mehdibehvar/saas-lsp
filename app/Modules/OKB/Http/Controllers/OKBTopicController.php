<?php

namespace App\Modules\OKB\Http\Controllers;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\Like\StoreLike;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\OKB\Http\Filters\OKBTopicsFilter;
use App\Modules\OKB\Validators\OKBTopicValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;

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

        $topics = $topics->orderBy('created_at', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::appView('modules.okb.topic.list', compact('topics', 'customTypes'));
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

        return WebResponse::appView('modules.okb.topic.screen', compact('topic', 'relatedTopics'));
    }

    public function add()
    {
        $customTypes = EntityCustomType::query()
            ->where('entity', '=', OKBTopic::class)
            ->get();

        return WebResponse::appView('modules.okb.topic.form', compact('customTypes'));
    }

    public function createOrUpdate(Request $request, OKBTopic $topic)
    {
        $topicValidator = OKBTopicValidator::validateOrFail($request->all());
        $user = UserService::user();
        $data = $topicValidator->only([
                                          'entity_type', 'entity_id', 'title',
                                          'content', 'is_public', 'section',
                                          'custom_type'
                                      ]);

        if (! $topic->exists) {
            $topic->creator()->associate($user);
        }

        if (! $topic->exists && isset($data['entity_type'])) {
            $modelData = config('support.model_map.'.$data['entity_type']);
            $entity = $modelData['model']::query()->find($data['entity_id']);
            $topic->entity()->associate($entity);
        }

        $topic->custom_type_id = $data['custom_type'] ?? $topic->custom_type_id;
        $topic->title = $data['title'];
        $topic->content = $data['content'];
        $topic->is_public = $data['is_public'] ?? 0;
        $topic->created_at = now();
        $topic->save();

        $fileData = json_decode($request->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData, $data['title']);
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

        return JsonResponse::success('', ['html' => $html]);
    }
}
