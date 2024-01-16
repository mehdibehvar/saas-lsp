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

namespace App\Core\ShortLink\Utilities;

use App\Core\General\Utilities\UrlParser;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Events\Posts\PostCreated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\Support\Events\TopicCreated;

class EventsUtility
{
    public static function getSlug($event): ?string
    {
        return match (\get_class($event)) {
            PostCreated::class, PostUpdated::class => 'p' . base_convert((string)$event->post->id, 10, 32),
            ProductCreated::class, ProductUpdated::class => 'c' . base_convert((string)$event->product->id, 10, 32),
            CourseCreated::class, CourseUpdated::class => 'h' . base_convert((string)$event->course->id, 10, 32),
            TopicCreated::class => 't' . base_convert((string)$event->topic->id, 10, 32),
            HookCreated::class, HookUpdated::class  => 'f' . base_convert(((string)$event->hook->id), 10, 32),
        };
    }

    public static function getUrl($event): string
    {
        return match (\get_class($event)) {
            PostCreated::class, PostUpdated::class => UrlParser::parse(
                $event->post,
                setting('post_url_variabled')
            ),
            HookCreated::class, HookUpdated::class => UrlParser::parse(
                $event->hook,
                setting('hook_url_variabled')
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
}
