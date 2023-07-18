<?php

namespace App\Modules\CMS\Enums;

enum PostType: string
{
    case Post = 'post';
    case Page = 'page';
    case Video = 'video';
    case Podcast = 'podcast';
    case Gallery = 'gallery';

    public function toPersian(): string
    {
        return match ($this) {
            PostType::Post => 'مقاله',
            PostType::Page => 'برگه',
            PostType::Video => 'ویدیو',
            PostType::Podcast => 'پادکست',
            PostType::Gallery => 'گالری',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            PostType::Post => 'si-chart-bar',
            PostType::Page => 'si-book',
            PostType::Video => 'si-video-camera',
            PostType::Podcast => 'si-music-note-2',
            PostType::Gallery => 'si-image-2',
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
