<?php

declare(strict_types=1);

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

namespace App\Modules\Support\Providers;

use App\Models\Contracts\BaseModelContract;
use App\Modules\Support\Events\ReplyCreated;
use App\Modules\Support\Events\TopicCreated;
use App\Modules\Support\Events\TopicVerified;
use App\Modules\Support\Listeners\MarkTopicAsReplied;
use App\Modules\Support\Listeners\MarkTopicAsResolved;
use App\Modules\Support\Listeners\SendTopicNotifications;
use App\Modules\Support\Services\CreateTopic;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SupportEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        TopicCreated::class => [SendTopicNotifications::class],
        ReplyCreated::class => [MarkTopicAsReplied::class, SendTopicNotifications::class],
        TopicVerified::class => [MarkTopicAsResolved::class],
    ];

    public function boot()
    {
        parent::boot();

        CreateTopic::addEventHandler(
            function (BaseModelContract $topic, object $topicData) {
                return new TopicCreated($topic, $topicData->creator);
            }
        );
    }
}
