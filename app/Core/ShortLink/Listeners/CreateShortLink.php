<?php

namespace App\Core\ShortLink\Listeners;

use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Modules\CMS\Events\PostCreated;
use App\Modules\CMS\Events\PostUpdated;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\Support\Events\TopicCreated;
use InvalidArgumentException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class CreateShortLink implements ShouldQueue
{
    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle($event): void
    {
        if (!$this->eventIsValid($event)) {
            throw new InvalidArgumentException('The Event is invalid!');
        }
        $entity = EventsUtility::getEntity($event);
        if (EntitiesUtility::haveShortLink($entity)) {
            return;
        }

        $defaultDomain = DomainUtility::getDefault();
        $data = (new LinkData(EventsUtility::getUrl($event)))
            ->setSlug(EventsUtility::getSlug($event))
            ->setEntityType($entity->getMorphClass())
            ->setEntityId($entity->getKey())
            ->setDomainId($defaultDomain->id);

        try {
            $this->shortener->create($data);
            return;
        } catch (ShortenerExceptions $e) {
        }

        // If the link is not created for any reason,
        // we will try to shorten the link once again without specifying the slug
        try {
            $data->setSlug(null);
            $this->shortener->create($data);
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), array_merge(
                $data->toArray(),
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            ));
        }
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
        ]);
    }
}
