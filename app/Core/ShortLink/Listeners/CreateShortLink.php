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
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Exceptions\LSPInvalidData;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Events\Posts\PostCreated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\Support\Events\TopicCreated;
use App\Core\General\Services\BusinessEvent\EventEntityExtractor;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateShortLink implements ShouldQueue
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

        $entity = EventEntityExtractor::getEntity($event);
        if (EntitiesUtility::haveShortLink($entity)) {
            return;
        }

        $data = $this->prepareShortLinkData($entity);

        $shortLink = $this->shortener->createAndSkipDuplicateSlug($data);
        $this->addEntityToShortLink($entity, $shortLink);
    }

    private function prepareShortLinkData($entity): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        $dto = new LinkData(EventsUtility::getUrl($entity));
        $dto->slug = EventsUtility::getSlug($entity);
        $dto->entityType = $entity->getMorphClass();
        $dto->entityId = $entity->getKey();
        $dto->domainId = $defaultDomain?->id;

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
            PostCreated::class,
            PostUpdated::class,
            CourseCreated::class,
            CourseUpdated::class,
            ProductCreated::class,
            ProductUpdated::class,
            TopicCreated::class,
            HookCreated::class,
            HookUpdated::class,
        ], true);
    }
}
