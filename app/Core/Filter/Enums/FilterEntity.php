<?php

namespace App\Core\Filter\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum FilterEntity: string
{
    use EnumHasPersianListTrait;

    case ShopProduct = 'shop_product';
    case RsFile = 'rs_file';
    case CmsPost = 'cms_post';

    public function toPersian()
    {
        return match ($this) {
            self::ShopProduct => 'محصول فروشگاهی',
            self::RsFile => 'فایل',
            self::CmsPost => 'مقالات',
        };
    }
}
