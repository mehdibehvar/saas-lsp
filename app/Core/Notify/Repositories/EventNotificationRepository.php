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

namespace App\Core\Notify\Repositories;

use App\Core\Notify\Entities\EventNotification;
use App\Repositories\BaseRepository;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Models\BaseModel;
class EventNotificationRepository extends BaseRepository
{
    public function model(): string
    {
        return EventNotification::class;
    }

    public function getNotifications(Event $currentEvent, ?BaseModel $eventEntity): Collection
    {
        return $this->model
            ::where('event_id', '=', $currentEvent->id)
            ->where(function (Builder $query) use ($eventEntity): void {
                $query->whereNull('entity_type')
                    ->when($eventEntity, function (Builder $query) use ($eventEntity): void {
                        $query->orWhere(function (Builder $query) use ($eventEntity): void {
                            $query->where('entity_type', '=', $eventEntity->getMorphClass())
                                ->where('entity_id', '=', $eventEntity->getKey());
                        });
                    });
            })
            ->where('is_active', '=', true)
            ->get();
    }
}
