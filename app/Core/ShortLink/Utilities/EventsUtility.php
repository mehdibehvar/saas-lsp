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
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Model;

class EventsUtility
{
    public static function getSlug(Model $model): ?string
    {
        return match (\get_class($model)) {
            Post::class    => 'p' . base_convert((string) $model->id, 10, 32),
            Product::class => 'c' . base_convert((string) $model->id, 10, 32),
            Course::class  => 'h' . base_convert((string) $model->id, 10, 32),
            Topic::class   => 't' . base_convert((string) $model->id, 10, 32),
            Hook::class    => 'f' . base_convert((string) $model->id, 10, 32),
        };
    }

    public static function getUrl(Model $model): string
    {
        return match (\get_class($model)) {
            Post::class => UrlParser::parse(
                $model,
                setting('post_url_variabled')
            ),
            Hook::class => UrlParser::parse(
                $model,
                setting('hook_url_variabled')
            ),
            Product::class => UrlParser::parse(
                $model,
                setting('lms_product_url_variabled')
            ),
            Course::class => UrlParser::parse(
                $model,
                setting('hlms_course_url_variabled')
            ),
            Topic::class => UrlParser::parse(
                $model,
                setting('support_topic_url_variabled')
            ),
        };
    }
}
