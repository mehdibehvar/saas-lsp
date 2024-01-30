<?php

namespace App\Core\ShortLink\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\ShortLink\Entities\AddShortLinkToEntity;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Exceptions\LSPInvalidData;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class ForceUpdateShortLink implements ShouldQueue
{
    use AddShortLinkToEntity;

    public function __construct(
        private readonly LinkShortener $shortener
    )
    {
    }

    public function handle(BusinessEvent $event): void
    {
        if (!LinkShortener::isActive()) {
            return;
        }

        $this->validateEvent($event);

        $entity = BusinessEventUtil::getEntity($event);
        $shortLink = EntitiesUtility::findShortLink($entity);
        $url = EventsUtility::getUrl($event);

        $data = $this->prepareData($url, $event, $entity);
        $this->emptyColumn($entity);
        $this->updateShortLink($shortLink, $data);
        $this->addEntityToShortLink($entity, $shortLink);
    }

    private function updateShortLink($shortLink, $data): ?ShortLink
    {
        try {
            return $this->shortener->update($shortLink, $data);
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), array_merge(
                $data->toArray(),
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            ));
        }

        return null;
    }

    private function prepareData($url, $event, $entity): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        return (new LinkData($url))
            ->setSlug(EventsUtility::getSlug($event))
            ->setEntityType($entity->getMorphClass())
            ->setEntityId($entity->getKey())
            ->setDomainId($defaultDomain?->id);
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
