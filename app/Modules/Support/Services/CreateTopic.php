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

namespace App\Modules\Support\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Support\DTOs\TopicDTO;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Mappers\TopicMapper;
use Illuminate\Contracts\Events\Dispatcher;

class CreateTopic
{
    private static array $eventHandlers;

    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly MediaService $mediaService
    ) {
    }

    public static function addEventHandler(\Closure $eventHandler): void
    {
        self::$eventHandlers[] = $eventHandler;
    }

    public function execute(TopicDTO $topicData): Topic
    {
        $topic = TopicMapper::entityMap(new Topic(), $topicData);
        $topic->save();

        if ($topicData->uniqueId) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $topicData->uniqueId,
                entityId: $topic->id,
                entityType: $topic->getMorphClass(),
            ));
        }


        foreach (self::$eventHandlers as $eventHandler) {
            $this->dispatcher->dispatch(
                $eventHandler($topic, $topicData)
            );
        }

        return $topic;
    }
}
