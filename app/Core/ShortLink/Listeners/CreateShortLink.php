<?php

namespace App\Core\ShortLink\Listeners;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\CMS\Events\PostCreated;
use App\Modules\CMS\Events\PostUpdated;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\Support\Events\TopicCreated;
use http\Exception\InvalidArgumentException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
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
        $entity = $this->getEntity($event);
        if ($this->shortLinkExists($entity)) {
            return;
        }

        $defaultDomain = DomainUtility::getDefault();
        $data = (new LinkData($this->getUrl($event)))
            ->setSlug($this->getSlug($event))
            ->setEntityType($entity->getMorphClass())
            ->setEntityId($entity->getKey())
            ->setDomainId($defaultDomain->id)
            ->setSource(ShortLinkSource::NoUTM);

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

    private function getEntity($event): Model
    {
        return match (get_class($event)) {
            PostCreated::class, PostUpdated::class => $event->post,
            ProductCreated::class, ProductUpdated::class => $event->product,
            CourseCreated::class, CourseUpdated::class => $event->course,
            TopicCreated::class => $event->topic,
        };
    }

    private function getSlug($event): ?string
    {
        return match (get_class($event)) {
            PostCreated::class, PostUpdated::class => 'p' . base_convert($event->post->id, 10, 32),
            ProductCreated::class, ProductUpdated::class => 'c' . base_convert($event->product->id, 10, 32),
            CourseCreated::class, CourseUpdated::class => 'h' . base_convert($event->course->id, 10, 32),
            TopicCreated::class => 't' . base_convert($event->topic->id, 10, 32),
        };
    }

    private function getUrl($event): string
    {
        return match (get_class($event)) {
            PostCreated::class, PostUpdated::class => UrlParser::parse(
                $event->post,
                setting('post_url_variabled')
            ),
            ProductCreated::class, ProductUpdated::class => UrlParser::parse(
                $event->product,
                setting('lms_product_url_variabled')
            ),
            CourseCreated::class, CourseUpdated::class => UrlParser::parse(
                $event->course,
                setting('hlms_course_url_variabled')
            ),
            TopicCreated::class => UrlParser::parse(
                $event->topic,
                setting('support_topic_url_variabled')
            ),
        };
    }

    public function shortLinkExists(Model $entity): bool
    {
        return ShortLink::query()
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->getKey())
            ->where('source', '=', ShortLinkSource::NoUTM)
            ->exists();
    }

    public function eventIsValid($event): bool
    {
        return in_array(get_class($event), [
                PostCreated::class,
                PostUpdated::class,
                CourseCreated::class,
                CourseUpdated::class,
                ProductCreated::class,
                ProductUpdated::class,
                TopicCreated::class,
            ]
        );
    }
}
