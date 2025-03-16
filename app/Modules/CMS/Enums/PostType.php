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

namespace App\Modules\CMS\Enums;

enum PostType: string
{
    case Post         = 'post';
    case Page         = 'page';
    case Video        = 'video';
    case Podcast      = 'podcast';
    case Gallery      = 'gallery';
    case Terminology  = 'terminology';
    case Encyclopedia = 'encyclopedia';
    case Story        = 'story';
    case Landing      = 'landing';

    public function toPersian(): string
    {
        return match ($this) {
            PostType::Post         => 'مقاله',
            PostType::Page         => 'برگه',
            PostType::Video        => 'ویدیو',
            PostType::Podcast      => 'پادکست',
            PostType::Gallery      => 'گالری',
            PostType::Terminology  => 'واژه‌ نامه',
            PostType::Encyclopedia => 'دانش‌ نامه',
            PostType::Story        => 'استوری',
            PostType::Landing      => 'لندینگ'
        };
    }

    public function icon(): string
    {
        return match ($this) {
            PostType::Post         => 'si-chart-bar',
            PostType::Page         => 'si-book',
            PostType::Video        => 'si-video-camera',
            PostType::Podcast      => 'si-mic',
            PostType::Gallery      => 'si-image-2',
            PostType::Terminology  => 'si-elements-2-r',
            PostType::Encyclopedia => 'si-book-open',
            PostType::Story        => 'si-play-slowmotion-r',
            PostType::Landing      => 'si-grid-16-r'
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (PostType::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
