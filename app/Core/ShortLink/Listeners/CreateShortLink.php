<?php

namespace App\Core\ShortLink\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\PostCreated;
use App\Modules\CMS\Events\PostUpdated;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\Support\Events\TopicCreated;
use App\Exceptions\LSPInvalidData;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateShortLink implements ShouldQueue
{
    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle(BusinessEvent $event): void
    {
        if (!LinkShortener::isActive()) {
            return;
        }

        if (!$this->eventIsValid($event)) {
            throw new LSPInvalidData('The Event is invalid!');
        }
        $entity = BusinessEventUtil::getEntity($event);
        if (EntitiesUtility::haveShortLink($entity)) {
            return;
        }

        $defaultDomain = DomainUtility::getDefault();
        $data = (new LinkData(EventsUtility::getUrl($event)))
            ->setSlug(EventsUtility::getSlug($event))
            ->setEntityType($entity->getMorphClass())
            ->setEntityId($entity->getKey())
            ->setDomainId($defaultDomain?->id);

        $this->shortener->createAndSkipDuplicateSlug($data);
    }

    private function eventIsValid($event): bool
    {
        return in_array(get_class($event), [
            PostCreated::class,
            PostUpdated::class,
            CourseCreated::class,
            CourseUpdated::class,
            ProductCreated::class,
            ProductUpdated::class,
            TopicCreated::class,
            HookCreated::class,
        ]);
    }
}
