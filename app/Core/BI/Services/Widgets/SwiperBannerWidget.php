<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\Banner;
use App\Core\BI\Services\Types\Structure;

class SwiperBannerWidget extends BaseWidget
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
                'http://localhost:8080/img/demo/banner-lg-height.png',
                'http://localhost:8080/dashboard',
                'image source',
            )
            ->setDataset(
                'http://localhost:8080/img/demo/banner-lg-height.png',
                'http://localhost:8080/dashboard',
                'image source',
            )
            ->setDataset(
                'http://localhost:8080/img/demo/banner-lg-height.png',
                'http://localhost:8080/dashboard',
                'image source',
            );
    }
}