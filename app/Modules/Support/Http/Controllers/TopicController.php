<?php

namespace App\Modules\Support\Http\Controllers;

use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Events\TopicDisliked;
use App\Modules\Support\Events\TopicLiked;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\Like\StoreLike;
use App\Modules\Organization\Entities\Organization;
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
use App\Modules\Organization\Entities\OrganizationResource;
use Illuminate\Support\Facades\DB;

class TopicController
{
    public function list(Request $request)
    {
        event(new UserRegistered(User::query()->find(32470)));

        $user = UserService::user();
        $topics = (new TopicsFilter)
            ->status($request->get('status'))
            ->search($request->get('s'))
            ->orderByTeam();

        if ($request->get('me') == 1) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->orderBy('created_at', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::view('modules.support.topic.list', compact('topics'));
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
            ->where('entity_type', '=', $topic->entity?->getMorphClass())
            ->where('entity_id', '=', $topic->entity->id ?? null)
            ->select(['id', 'title', 'likes'])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return WebResponse::view('modules.support.topic.screen', compact('topic', 'relatedTopics'));
    }

    public function add()
    {
        $communities = Community::getForSelect();
        $departments = Organization::query()
            ->where('parent_id', '=', 1)
            ->pluck('name_en', 'id')
            ->toArray();

        return WebResponse::view('modules.support.topic.form', compact('communities', 'departments'));
    }

    public function createOrUpdate(Request $request, Topic $topic)
    {
        if (!$request->is('api/*')) {
            $topicValidator = TopicValidator::validateOrFail($request->all());
        } else {
            $topicValidator = TopicValidator::fromRequest($request->all());
            if ($topicValidator->hasErrors() or $topicValidator->hasCustomError()) {
                return JsonResponse::unprocessableEntity($topicValidator->errorsForApi()[0]);
            }
        }

        $user = UserService::user();
        $data = $topicValidator->only([
            'entity_type', 'entity_id', 'title',
            'content', 'is_anonymous', 'section',
            'community', 'department',
        ]);

        if (!$topic->exists && isset($data['entity_type'])) {
            $entity = DB::table($data['entity_type'])->find($data['entity_id']);
//            $topic->entity()->associate($entity);
            if($entity){
                $topic->entity_type = $data['entity_type'];
                $topic->entity_id = $data['entity_id'];
            }
        }

        if (!$topic->exists) {
            $topic->creator()->associate($user);
        }
        $topic->title = $data['title'];
        $topic->content = $data['content'];
        $topic->status = TopicStatus::OPENED;
        $topic->is_anonymous = (bool)($data['is_anonymous'] ?? null);
        $topic->section = $data['section'] ?? TopicSection::TICKETING;
        $topic->community_id = (isset($data['community']) and is_numeric($data['community'])) ? $data['community'] : null;
        $topic->save();

        if (isset($data['department'])) {
            OrganizationResource::query()
                ->updateOrCreate([
                    'organization_id' => $data['department'],
                    'entity_type' => 'support_topics',
                    'entity_id' => $topic->id,
                ]);
        }

        $fileData = json_decode($request->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData, $data['title']);
        if ($attachment instanceof Attachment) {
            $topic->attachments()->save($attachment);
        }

        event(new TopicCreated($topic, $user));

        return JsonResponse::success('تاپیک با موفقیت ذخیره شد', [
            'id' => $topic->id,
            'title' => $topic->title,
            'slug' => $topic->slug,
            'community' => $topic->community,
        ]);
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
            'Component::like',
            ['entity' => $topic, 'route' => route('support.topic.like', $topic->id)]
        )->render();

        $isLiked ? event(new TopicLiked($topic, $user)) : event(new TopicDisliked($topic, $user));

        return JsonResponse::success('', ['html' => $html]);
    }
}
