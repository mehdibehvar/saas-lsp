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
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Exceptions\LSPInvalidData;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Events\Posts\PostCreated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateShortLink implements ShouldQueue
{
    public function __construct(
        private readonly LinkShortener $shortener
    ) {
    }

    public function handle(BusinessEvent $event): void
    {
        if (!LinkShortener::isActive()) {
            return;
        }

        $this->validateEvent($event);

        $entity = BusinessEventUtil::getEntity($event);
        if (EntitiesUtility::haveShortLink($entity)) {
            return;
        }

        $data = $this->prepareShortLinkData($event, $entity);

        $shortLink         = $this->shortener->createAndSkipDuplicateSlug($data);
        $urlColumnInEntity = $this->entityColumnForGeneratedShortLink($entity);
        if ($shortLink && $urlColumnInEntity) {
            $this->addLinkToEntity($entity, $shortLink, $urlColumnInEntity);
        }
    }

    private function prepareShortLinkData($event, $entity): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        return (new LinkData(EventsUtility::getUrl($event)))
            ->setSlug(EventsUtility::getSlug($event))
            ->setEntityType($entity->getMorphClass())
            ->setEntityId($entity->getKey())
            ->setDomainId($defaultDomain?->id)
        ;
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

    private function entityColumnForGeneratedShortLink($entity): ?string
    {
        $entityAsClass = \get_class($entity);
        $list          = [
            Hook::class => 'landing_short_url',
        ];

        return $list[$entityAsClass] ?? null;
    }

    private function addLinkToEntity($entity, $shortLink, $column): bool
    {
        return $entity->update([
            $column => $shortLink->short_url,
        ]);
    }
}
