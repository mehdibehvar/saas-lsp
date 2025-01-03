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

namespace App\Core\ShortLink\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\EventFetcher;
use App\Core\ShortLink\Entities\AddShortLinkToEntity;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Exceptions\LSPInvalidData;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Core\General\Services\BusinessEvent\EventEntityExtractor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class UpdateShortLink implements ShouldQueue
{
    use AddShortLinkToEntity;

    public function __construct(
        private readonly LinkShortener $shortener
    ) {}

    public function handle(BusinessEvent $event): void
    {
        if (!LinkShortener::isActive()) {
            return;
        }

        $this->validateEvent($event);

        $entity    = EventEntityExtractor::getEntity($event);
        if (! $entity) {
            Log::error('UpdateShortLink', [$event]);

            return;
        }
        $shortLink = EntitiesUtility::findShortLink($entity);
        // If there is no link for the entity, the process terminates.
        if (!$shortLink) {
            return;
        }
        $url = EventsUtility::getUrl($entity);
        // If the url of the entity has not changed, the process terminates.
        if ($shortLink->url === $url) {
            $this->addEntityToShortLink($entity, $shortLink);

            return;
        }

        $data = $this->prepareData($url, $entity);

        $this->updateShortLink($shortLink, $data);
        $this->addEntityToShortLink($entity, $shortLink);
    }

    private function updateShortLink($shortLink, $data): ?ShortLink
    {
        try {
            $this->shortener->update($shortLink, $data);
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), array_merge(
                $data->toArray(),
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            ));
        }

        return null;
    }

    private function prepareData($url, $entity): LinkData
    {
        $dto = new LinkData($url);
        $dto->entityType = $entity->getMorphClass();
        $dto->entityId = $entity->getKey();

        return $dto;
    }

    private function validateEvent($event): void
    {
        if (!$this->eventIsValid($event)) {
            throw new LSPInvalidData('The Event is invalid!');
        }
    }

    private function eventIsValid($event): bool
    {
        return \in_array(\get_class($event), [
            PostUpdated::class,
            CourseUpdated::class,
            ProductUpdated::class,
            HookUpdated::class,
        ], true);
    }
}
