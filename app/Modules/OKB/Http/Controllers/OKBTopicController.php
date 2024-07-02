<?php

declare(strict_types = 1);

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

namespace App\Modules\OKB\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\Like\StoreLike;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Entities\Term;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\OKB\Http\Filters\OKBTopicsFilter;
use App\Modules\OKB\Validators\OKBTopicValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OKBTopicController
{
    public function __construct(
        private readonly MediaService $mediaService
    ) {
    }

    public function list(Request $request)
    {
        $user        = Auth::user();
        $customTypes = SuperType::query()
            ->where('entity_type', '=', OKBTopic::class)
            ->get()
        ;
        $topics = (new OKBTopicsFilter($customTypes))
            ->search($request->get('s'))
            ->type($request->get('type'))
        ;

        $userCanReadTopics   = has_min_access(RoleLevel::Reader, 'okb', $user);
        $userCanAuthorTopics = has_min_access(RoleLevel::Author, 'okb', $user);
        if (!$userCanReadTopics || 1 === $request->get('me')) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.okb.topic.list',
            compact('topics', 'customTypes', 'userCanAuthorTopics', 'userCanReadTopics')
        );
    }

    public function screen(OKBTopic $topic)
    {
        $user = Auth::user();
        $topic->load(['replies', 'replies.media', 'entity', 'replies.replier', 'media']);
        $topic->increaseViewsCountByOne();
        $topic->document = $topic->getFirstMediaUrl(MediaCollectionEnum::DOCUMENT->value);
        $topic->replies->map(static function (OKBReply $reply): void {
            $reply->document = $reply->getFirstMediaUrl(MediaCollectionEnum::DOCUMENT->value);
        });

        $userCanEditTopics = has_min_access(RoleLevel::Editor, 'topic', $user);
        if (!$userCanEditTopics) {
            return WebResponse::view(
                'modules.okb.topic.screen',
                compact('topic', 'userCanEditTopics', 'user')
            );
        }

        $relatedTopics = OKBTopic::query()
            ->where('id', '!=', $topic->id)
            ->where('entity_type', '=', $topic->entity?->getMorphClass())
            ->where('entity_id', '=', $topic->entity->id ?? null)
            ->select(['id', 'title', 'likes'])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get()
        ;

        return WebResponse::view('modules.okb.topic.screen', compact('topic', 'relatedTopics'));
    }

    public function add()
    {
        $customTypes = SuperType::query()
            ->where('entity_type', '=', (new OKBTopic())->getMorphClass())
            ->get()
        ;
        $categories = Term::query()
            ->where('module', '=', 'OKBTopic')
            ->get()
        ;

        return WebResponse::view(
            'modules.okb.topic.form',
            compact('customTypes', 'categories')
        );
    }

    public function createOrUpdate(Request $request, OKBTopic $topic)
    {
        $topicValidator = OKBTopicValidator::validateOrFail($request->all());
        $user           = Auth::user();
        $data           = $topicValidator->only([
            'entity_type', 'entity_id', 'title',
            'content', 'is_public', 'section',
            'super_type', 'unique_id',
        ]);

        if (!$topic->exists) {
            $topic->creator()->associate($user);
        }

        if (!$topic->exists && isset($data['entity_type'])) {
            $entity = DB::table($data['entity_type'])->find($data['entity_id']);
            $topic->entity()->associate($entity);
        }

        $topic->super_type_id = $data['super_type'] ?? $topic->super_type_id;
        $topic->entity_type   = $data['entity_type'];
        $topic->entity_id     = $data['entity_id'];
        $topic->title         = $data['title'];
        $topic->content       = $data['content'];
        $topic->is_public     = (bool) ($data['is_public'] ?? 0);
        $topic->save();

        if (isset($data['unique_id'])) {
            $this->mediaService->assignToModel(
                new AssignMediaToModelDTO(
                    uniqueId: $data['unique_id'],
                    entityId: $topic->id,
                    entityType: $topic->getMorphClass()
                )
            );
        }

        return JsonResponse::success('تاپیک با موفقیت ذخیره شد');
    }

    public function delete(OKBTopic $topic)
    {
        $topic->delete();

        return JsonResponse::success("تاپیک {$topic->title} حذف شد.");
    }

    public function close(OKBTopic $topic)
    {
        $user = Auth::user();
        $topic->close($user)->save();

        return JsonResponse::success('تاپیک با موفقیت بسته شد.');
    }

    public function like(OKBTopic $topic)
    {
        $user = Auth::user();
        StoreLike::store($user, $topic);
        $html = WebResponse::view(
            'Component::like',
            [
                'entity' => $topic,
                'route'  => route('okb.topic.like', $topic->id),
            ]
        )->render();

        return JsonResponse::success('', [
            'html' => $html,
        ]);
    }
}
