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

namespace App\Core\Media\Providers;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Events\EntityStored;
use App\Core\Media\Events\MediaUploadedEvent;
use App\Core\Media\Listeners\AssignMediaToModel;
use App\Core\Media\Listeners\DeleteTmpFileListener;
use App\Models\Contracts\BaseModelContract;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Listeners\ProductItemVideoUploadedListener;
use App\Modules\Support\Services\CreateTopic;
use App\Modules\Support\Services\UpdateTopic;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAdded;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        EntityStored::class => [
            AssignMediaToModel::class,
        ],
        MediaHasBeenAdded::class => [
            DeleteTmpFileListener::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();

        $eventHandler = static function (BaseModelContract $topic, object $topicData) {
            return new EntityStored($topic, $topicData->uniqueId);
        };
        CreateTopic::addEventHandler($eventHandler);
        UpdateTopic::addEventHandler($eventHandler);

        // @deprecated
        Event::listen(function (MediaUploadedEvent $event): void {
            $listenerClass = match ($event->media->model_type) {
                (new ProductItem())->getMorphClass() => $this->handleLMSProductMedia($event),
                default                              => null,
            };

            if ($listenerClass) {
                $this->runListener($listenerClass, $event);
            }
        });
    }

    /** @deprecated */
    private function handleLMSProductMedia(MediaUploadedEvent $event): ?string
    {
        return match ($event->media->collection_name) {
            MediaCollectionEnum::VIDEO->value => ProductItemVideoUploadedListener::class,
            default                           => null,
        };
    }

    /** @deprecated */
    private function runListener($listenerClass, $event): void
    {
        if (class_exists($listenerClass) && method_exists($listenerClass, 'handle')) {
            $listenerInstance = new $listenerClass();
            $listenerInstance->handle($event);
        }
    }
}
