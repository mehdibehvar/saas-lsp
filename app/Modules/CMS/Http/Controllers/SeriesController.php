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


use App\Modules\CMS\Http\Requests\Web\CreateSeriesRequest;

class SeriesController
{
    public function create(
        CreateSeriesRequest $request,
    ) {
        $topic = $createTopic->execute(
            TopicMapper::requestMap($request, Auth::user())
        );

        return JsonResponse::success(
            'تاپیک با موفقیت ذخیره شد',
            [
                'id'        => $topic->id,
                'title'     => $topic->title,
                'slug'      => $topic->slug,
                'community' => $topic->community,
            ]
        );
    }

    public function update(
        UpdateTopicRequest $request,
        Topic $topic,
        UpdateTopic $updateTopic
    ) {
        $topicData = TopicMapper::requestMap($request, Auth::user());
        $topic     = $updateTopic->execute($topic, $topicData);

        return JsonResponse::success(
            'تاپیک با موفقیت ذخیره شد',
            [
                'id'        => $topic->id,
                'title'     => $topic->title,
                'slug'      => $topic->slug,
                'community' => $topic->community,
            ]
        );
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
        $user    = Auth::user();
        $isLiked = StoreLike::store($user, $topic);
        $html    = WebResponse::view(
            'Component::like',
            [
                'entity' => $topic,
                'route'  => route('support.topic.like', $topic->id),
            ]
        )->render();

        $isLiked ? event(new TopicLiked($topic, $user)) : event(new TopicDisliked($topic, $user));

        return JsonResponse::success('', [
            'html' => $html,
        ]);
    }
}
