<?php

namespace Modules\CMS\Enums;

enum PostType: string
{
    case Post = 'post';
    case Page = 'page';
    case Video = 'video';
    case Podcast = 'podcast';
    case Qa = 'qa';

    public function toPersian(): string
    {
        return match ($this) {
            PostType::Post => 'مقاله',
            PostType::Page => 'برگه',
            PostType::Video => 'ویدیو',
            PostType::Podcast => 'پادکست',
            PostType::Qa => 'سوالات متداول',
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
