<?php

namespace App\Core\Filter\Enums;


enum FilterEntity: string
{
    case ShopProduct = 'shop_product';
    case RsFile = 'rs_file';
    case CmsPost = 'cms_post';
}
