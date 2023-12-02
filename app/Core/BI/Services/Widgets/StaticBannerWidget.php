<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\Banner;
use App\Core\BI\Services\Types\Structure;

class StaticBannerWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('banner', 'banner');
    }

    public function banner(): Banner
    {
        return (new Banner())
            ->setDataset(
                'http://localhost:8080/img/demo/banner-sm-height.png',
                'http://localhost:8080/dashboard',
                'image source',
            );
    }
}