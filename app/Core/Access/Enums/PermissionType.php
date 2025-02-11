<?php

namespace App\Core\Access\Enums;

enum PermissionType: string
{
    case Menu = 'menu';
    case Manage = 'manage';
    case Create = 'create';
    case Read = 'read';
    case Update = 'update';
    case Delete = 'delete';
    case List = 'list';
    case Publish = 'publish';

    public function toPersian(): string
    {
        return match($this) {
            self::Menu => 'منو',
            self::Manage => 'مدیریت',
            self::Create => 'ایجاد',
            self::Read => 'مشاهده',
            self::Update => 'ویرایش',
            self::Delete => 'حذف',
            self::List => 'لیست',
            self::Publish => 'انتشار'
        };
    }
}
