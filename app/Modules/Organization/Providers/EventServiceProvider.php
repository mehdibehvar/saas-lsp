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

namespace App\Modules\Organization\Providers;

use App\Models\Contracts\BaseModelContract;
use App\Modules\Organization\Events\EntityStored;
use App\Modules\Organization\Listeners\EntityConnector;
use App\Modules\Support\Services\CreateTopic;
use App\Modules\Support\Services\UpdateTopic;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as BaseEventServiceProvider;

class EventServiceProvider extends BaseEventServiceProvider
{
    protected $listen = [
        EntityStored::class => [
            EntityConnector::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();

        $eventHandler = static function (BaseModelContract $topic, object $topicData) {
            return new EntityStored($topic, $topicData->department);
        };
        CreateTopic::addEventHandler($eventHandler);
        UpdateTopic::addEventHandler($eventHandler);
    }
}
