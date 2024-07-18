<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Support\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\Like\StoreLike;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Organization\Entities\OrganizationResource;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;
use App\Modules\Support\Events\TopicClosed;
use App\Modules\Support\Events\TopicCreated;
use App\Modules\Support\Events\TopicDeleted;
use App\Modules\Support\Events\TopicDisliked;
use App\Modules\Support\Events\TopicLiked;
use App\Modules\Support\Http\Filters\TopicsFilter;
use App\Modules\Support\Validators\TopicValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopicController
{
    public function __construct(
        private MediaService $mediaService
    )
    {

    }

    public function list(Request $request)
    {
        $user = Auth::user();
        $topics = (new TopicsFilter())
            ->withCount('replies')
            ->with(['creator', 'attachments', 'community', 'lastReplier', 'resolver'])
            ->status($request->get('status'))
            ->search($request->get('s'));

        $userCanReadTopics = has_min_access(RoleLevel::Reader, 'support', $user);
        $userCanAuthorTopics = has_min_access(RoleLevel::Author, 'support', $user);

        if (! $userCanReadTopics || $request->get('me') === 1) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')));

        return WebResponse::view(
            'modules.support.topic.list',
            compact('topics', 'userCanReadTopics', 'userCanAuthorTopics')
        );
    }

    public function screen(Topic $topic)
    {
        $user = Auth::user();
        $topic->load(['replies', 'replies.media', 'entity', 'replies.replier', 'media']);

        $topic->addViews()->save();
        if ($user->id === $topic->creator_id) {
            $topic->updateCreatorLastSeen();
        }

        $userCanEditTopics = has_min_access(RoleLevel::Editor, 'support', $user);

        $topic->attachment_url = $topic->getFirstMediaUrl(MediaCollectionEnum::SUPPORT->value);
        $topic->replies->map(function ($reply) {
            $reply->attachment_url = $reply->getFirstMediaUrl(MediaCollectionEnum::SUPPORT->value);
        });

        if (! $userCanEditTopics) {
            return WebResponse::view(
                'modules.support.topic.screen',
                compact('topic', 'userCanEditTopics', 'user')
            );
        }

        $relatedTopics = Topic::query()
            ->where('id', '!=', $topic->id)
            ->where('entity_type', '=', $topic->entity?->getMorphClass())
            ->where('entity_id', '=', $topic->entity->id ?? null)
            ->select(['id', 'title', 'likes'])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return WebResponse::view(
            'modules.support.topic.screen',
            compact('topic', 'relatedTopics', 'userCanEditTopics', 'user')
        );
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
        $topicValidator = TopicValidator::fromRequest($request->all());
        if ($topicValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity($topicValidator->errorsForApi()[0]);
        }

        $user = Auth::user();
        $data = $topicValidator->only([
            'entity_type', 'entity_id', 'title',
            'content', 'is_anonymous', 'section',
            'community', 'department',
        ]);

        if (! $topic->exists && isset($data['entity_type'])) {
            $entity = DB::table($data['entity_type'])->find($data['entity_id']);
            if ($entity) {
                $topic->entity_type = $data['entity_type'];
                $topic->entity_id = $data['entity_id'];
            }
        }

        $topic->creator_id ??= $user->id;
        $topic->title = $data['title'];
        $topic->slug = slugify($data['title']);
        $topic->content = $data['content'];
        $topic->status = TopicStatus::OPENED;
        $topic->is_anonymous = (bool)($data['is_anonymous'] ?? null);
        $topic->section = $data['section'] ?? TopicSection::TICKETING;
        $topic->community_id = $data['community'] ?? null;
        $topic->save();

        if (isset($data['department'])) {
            OrganizationResource::query()
                ->updateOrCreate([
                    'organization_id' => $data['department'],
                    'entity_type' => 'support_topics',
                    'entity_id' => $topic->id,
                ]);
        }

        if ($topicValidator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $topicValidator->get('unique_id'),
                entityId: $topic->id,
                entityType: $topic->getMorphClass(),
            ));
        }
//        $fileData   = json_decode($request->get('attachment') ?? "", true);
//        $attachment = Attachment::createOrUpdate($fileData, $data['title']);
//        if ($attachment instanceof Attachment) {
//            $topic->attachments()->save($attachment);
//        }

        if ($topic->wasRecentlyCreated) {
            event(new TopicCreated($topic, $user));
        }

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

        event(new TopicDeleted($topic, Auth::user()));

        return JsonResponse::success("تاپیک {$topic->title} حذف شد.");
    }

    public function close(Topic $topic)
    {
        $user = Auth::user();
        $topic->close($user)->save();

        event(new TopicClosed($topic, $user));

        return JsonResponse::success('تاپیک با موفقیت بسته شد.');
    }

    public function like(Topic $topic)
    {
        $user = Auth::user();
        $isLiked = StoreLike::store($user, $topic);
        $html = WebResponse::view(
            'Component::like',
            [
                'entity' => $topic,
                'route' => route('support.topic.like', $topic->id),
            ]
        )->render();

        $isLiked ? event(new TopicLiked($topic, $user)) : event(new TopicDisliked($topic, $user));

        return JsonResponse::success('', [
            'html' => $html,
        ]);
    }
}
