<?php

namespace App\Modules\CMS\Enums;

enum PostType: string
{
    case Post = 'post';
    case Page = 'page';
    case Video = 'video';
    case Podcast = 'podcast';
    case Gallery = 'gallery';
    case Terminology = 'terminology';

    public function toPersian(): string
    {
        return match ($this) {
            PostType::Post => 'مقاله',
            PostType::Page => 'برگه',
            PostType::Video => 'ویدیو',
            PostType::Podcast => 'پادکست',
            PostType::Gallery => 'گالری',
            PostType::Terminology => 'واژگان'
        };
    }

    public function icon(): string
    {
        return match ($this) {
            PostType::Post => 'si-chart-bar',
            PostType::Page => 'si-book',
            PostType::Video => 'si-video-camera',
            PostType::Podcast => 'si-mic',
            PostType::Gallery => 'si-image-2',
            PostType::Terminology => 'si-elements-2-r'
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
