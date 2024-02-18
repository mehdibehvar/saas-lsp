<?php

namespace App\Core\Attribute\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum AttributeEntity: string
{
    use EnumHasPersianListTrait;

    case ShopProduct = 'shop_product';
    case RsFile = 'rs_file';
    case CmsPost = 'cms_post';
    case Portfolio = 'portfolio';

    public function toPersian()
    {
        return match ($this) {
            self::ShopProduct => 'محصول فروشگاهی',
            self::RsFile => 'فایل املاک',
            self::CmsPost => 'مقالات',
            self::Portfolio => 'پروژه ها',
        };
    }
}
