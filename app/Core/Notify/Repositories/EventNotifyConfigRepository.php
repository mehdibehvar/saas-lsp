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

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Platform\Event\Entities\Event;
use App\Models\Contracts\BaseModelContract;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class EventNotifyConfigRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'   => '=',
        'name' => 'like',
    ];

    public function model(): string
    {
        return EventNotifyConfig::class;
    }

    public function getNotifications(Event $currentEvent, ?BaseModelContract $eventEntity): Collection
    {
        return $this->model::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where(static function (Builder $query) use ($eventEntity): void {
                $query->whereNull('entity_type')
                    ->when($eventEntity, static function (Builder $query) use ($eventEntity): void {
                        $query->orWhere(static function (Builder $query) use ($eventEntity): void {
                            $query->where('entity_type', '=', $eventEntity->getMorphClass())
                                ->where('entity_id', '=', $eventEntity->getKey())
                            ;
                        });
                    })
                ;
            })
            ->where('is_active', '=', true)
            ->get()
        ;
    }
}
