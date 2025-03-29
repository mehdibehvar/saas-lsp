<?php

namespace App\Core\Term\Enums;

enum TermModule: string
{
    case CMS = 'cms';
    case LMS = 'lms';
    case Shop = 'shop';
    case OKBTopic = 'OKBTopic';
    case Support = 'support';
    case General = 'general';
    case Portfolio = 'portfolio';
    case User = 'user';

    public function toPersian(): string
    {
        return match ($this) {
            TermModule::CMS => 'مقالات وبلاگ',
            TermModule::LMS => 'دوره‌های آموزشی',
            TermModule::Shop => 'محصولات فروشگاه',
            TermModule::OKBTopic => 'پایگاه دانش سازمان',
            TermModule::Support => 'پشتیبانی',
            TermModule::General => 'عمومی',
            TermModule::Portfolio => 'پرتفولیو',
            TermModule::User => 'کاربران',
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
