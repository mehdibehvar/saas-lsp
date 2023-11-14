<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\BannerType;
use App\Core\BI\Services\Types\StructureType;

class StaticBannerWidget extends BaseWidget
{
    public function structure(): StructureType
    {
        return (new StructureType($this))
            ->make('banner', 'banner');
    }

    public function banner(): BannerType
    {
        return (new BannerType())
            ->setDataset(
                'http://localhost:8080/img/demo/banner-sm-height.png',
                'http://localhost:8080/dashboard',
                'image source',
            );
    }
}