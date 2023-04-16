<?php

namespace App\Core\Term\Enums;

enum TermModule: string
{
    case CMS = 'cms';
    case LMS = 'lms';
    case Shop = 'shop';

    public function toPersian(): string
    {
        return match ($this) {
            TermModule::CMS => 'سیستم مدیریت محتوا',
            TermModule::LMS => 'سسیتم مدیریت آموزش',
            TermModule::Shop => 'فروشگاه',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (TermModule::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
