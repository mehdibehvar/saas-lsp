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
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Exceptions\LSPInvalidData;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Core\General\Services\BusinessEvent\EventEntityExtractor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class ForceUpdateShortLink implements ShouldQueue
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

        if (!$this->isEventInEntityList($event)) {
            throw new LSPInvalidData('The Event is invalid!');
        }

        $entity    = EventEntityExtractor::getEntity($event);
        $shortLink = EntitiesUtility::findShortLink($entity);
        $shortLink = !is_null($shortLink) && $this->isShortLinkHookDownloadFile($entity, $shortLink) ? null : $shortLink;
        $url       = EventsUtility::getUrl($entity);

        $data = $this->prepareData($url, $entity);
        $shortLink = $this->updateShortLink($data, $shortLink);
        if(!$shortLink){
            return;
        }
        $this->emptyColumn($entity);
        $this->addEntityToShortLink($entity, $shortLink);
    }

    private function updateShortLink(LinkData $data, ?ShortLink $shortLink = null): ?ShortLink
    {
        try {
            return null === $shortLink
                ? $this->shortener->createAndSkipDuplicateSlug($data)
                : $this->shortener->update($shortLink, $data);
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), array_merge(
                $data->toArray(),
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            ));
        }

        return null;
    }

    private function prepareData(string $url, Model $entity): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        $dto = new LinkData($url);
        $dto->slug = EventsUtility::getSlug($entity);
        $dto->entityType = $entity->getMorphClass();
        $dto->entityId = $entity->getKey();
        $dto->domainId = $defaultDomain?->id;

        return $dto;
    }

    private function isEventInEntityList(BusinessEvent $event): bool
    {
        $allowedEntitiesList = [
            PostUpdated::class,
            CourseUpdated::class,
            ProductUpdated::class,
            HookUpdated::class,
        ];

        return \in_array(\get_class($event), $allowedEntitiesList, true);
    }

    private function isShortLinkHookDownloadFile(Model $model, ShortLink $shortLink): bool
    {
        if(!$model instanceof Hook){
            return false;
        }

        return str_contains($shortLink->url, 'download');
    }
}
