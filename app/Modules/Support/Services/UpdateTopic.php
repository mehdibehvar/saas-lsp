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

use App\Modules\Support\DTOs\TopicDTO;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Mappers\TopicMapper;
use Illuminate\Contracts\Events\Dispatcher;

class UpdateTopic
{
    private static array $events;

    public function __construct(
        private readonly Dispatcher $dispatcher
    ) {
    }

    public static function addEventHandler(\Closure $eventHandler): void
    {
        self::$events[] = $eventHandler;
    }

    public function execute(Topic $topic, TopicDTO $topicData): Topic
    {
        $topic = TopicMapper::entityMap($topic, $topicData);
        $topic->save();

        foreach (self::$events as $eventHandler) {
            $this->dispatcher->dispatch(
                $eventHandler($topic, $topicData)
            );
        }

        return $topic;
    }
}
