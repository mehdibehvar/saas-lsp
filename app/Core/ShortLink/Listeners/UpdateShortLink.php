<?php

namespace App\Core\ShortLink\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Exceptions\LSPInvalidData;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class UpdateShortLink implements ShouldQueue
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
        $shortLink = EntitiesUtility::findShortLink($entity);
        // If there is no link for the entity, the process terminates.
        if (!$shortLink) {
            return;
        }
        $url = EventsUtility::getUrl($event);
        // If the url of the entity has not changed, the process terminates.
        if ($shortLink->url == $url) {
            return;
        }
        $data = (new LinkData($url))
            ->setEntityId($entity->getKey())
            ->setEntityType($entity->getMorphClass());

        try {
            $this->shortener->update($shortLink, $data);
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
            PostUpdated::class,
            CourseUpdated::class,
            ProductUpdated::class,
        ]);
    }
}
