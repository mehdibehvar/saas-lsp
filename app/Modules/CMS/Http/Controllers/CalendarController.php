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

namespace App\Modules\CMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Transformers\LongTextTransformer;
use Illuminate\Http\Request;

class CalendarController
{
    public function contentCalendar(Request $request)
    {
        $posts = (new PostFilter())
            ->select(['id', 'title', 'content', 'slug', 'type', 'author_id', 'status', 'deadline', 'content'])
            ->search($request->get('s'))
            ->byMultipleStatus([
                PostStatus::Draft->value,
                PostStatus::Pending->value,
                PostStatus::Verified->value,
            ])
            ->between('deadline', $request->get('start'), $request->get('end'))
            ->with([
                'terms:id,name_fa',
                'user:id,display_name,email,avatar_url',
                'user',
            ])
            ->orderByDesc('deadline')
            ->latest()
            ->paginate()
        ;

        foreach ($posts as $post) {
            if (!empty($post->content)) {
                $post->content = (new LongTextTransformer($request))->transform($post->content);
            }
        }

        return WebResponse::view('modules.cms.content-calendar.list', compact('posts'));
    }
}
