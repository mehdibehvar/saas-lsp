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

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Support\DTOs\TopicListDto;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Requests\CreateTopicRequest;
use App\Modules\Support\Mappers\TopicMapper;
use App\Modules\Support\Services\CreateTopic;
use App\Modules\Support\Services\TopicRichCollector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopicController extends Controller
{
    private TopicRichCollector $topicRichCollector;

    public function __construct()
    {
        $this->topicRichCollector = new TopicRichCollector();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->topicRichCollector->fromRequest($request)->result());
    }

    public function list(Request $request)
    {
        $this->topicRichCollector->list($request, TopicListDto::argument($request->all()));

        return JsonResponse::success('', $this->topicRichCollector->result('list'));
    }

    public function find(Request $request, $id)
    {
        try {
            $this->topicRichCollector->find($request, [
                'id' => $id,
            ]);
        } catch (\InvalidArgumentException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('', $this->topicRichCollector->result('find'));
    }

    public function create(
        CreateTopicRequest $request,
        CreateTopic $createTopic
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

    public function relatedTopics(Request $request, Topic $topic)
    {
        $this->topicRichCollector->relatedTopics($request, [
            'topic_id' => $topic->id,
        ]);

        return JsonResponse::success('', $this->topicRichCollector->result('related_topics'));
    }

    public function participants(Request $request, Topic $topic)
    {
        $this->topicRichCollector->participants($request, [
            'topic_id' => $topic->id,
        ]);

        return JsonResponse::success('', $this->topicRichCollector->result('participants'));
    }
}
