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

namespace App\Modules\Support\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\TopicsFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresentTopicController
{
    public function list(Request $request)
    {
        $user   = Auth::user();
        $topics = (new TopicsFilter())
            ->withCount('replies')
            ->with(['creator', 'community', 'lastReplier', 'resolver'])
            ->status($request->get('status'))
            ->search($request->get('s'))
        ;

        $userCanReadTopics   = has_min_access(RoleLevel::Reader, 'support', $user);
        $userCanAuthorTopics = has_min_access(RoleLevel::Author, 'support', $user);

        if (!$userCanReadTopics || 1 === $request->get('me')) {
            $topics = $topics->creator($user);
        }

        $topics = $topics->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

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
        $topic->replies->map(static function ($reply): void {
            $reply->attachment_url = $reply->getFirstMediaUrl(MediaCollectionEnum::SUPPORT->value);
        });

        if (!$userCanEditTopics) {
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
            ->get()
        ;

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
            ->toArray()
        ;

        return WebResponse::view(
            'modules.support.topic.form',
            compact('communities', 'departments')
        );
    }
}
