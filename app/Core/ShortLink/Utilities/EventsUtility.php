<?php

namespace App\Core\ShortLink\Utilities;

use App\Core\General\Utilities\UrlParser;
use App\Modules\CMS\Events\PostCreated;
use App\Modules\CMS\Events\PostUpdated;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Database\Eloquent\Model;

class EventsUtility
{
    public static function getSlug($event): ?string
    {
        return match (get_class($event)) {
            PostCreated::class, PostUpdated::class => 'p' . base_convert($event->post->id, 10, 32),
            ProductCreated::class, ProductUpdated::class => 'c' . base_convert($event->product->id, 10, 32),
            CourseCreated::class, CourseUpdated::class => 'h' . base_convert($event->course->id, 10, 32),
            TopicCreated::class => 't' . base_convert($event->topic->id, 10, 32),
        };
    }

    public static function getUrl($event): string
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

    public static function getEntity($event): Model
    {
        return match (get_class($event)) {
            PostCreated::class, PostUpdated::class => $event->post,
            ProductCreated::class, ProductUpdated::class => $event->product,
            CourseCreated::class, CourseUpdated::class => $event->course,
            TopicCreated::class => $event->topic,
        };
    }
}
