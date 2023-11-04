<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\BannerType;

class StaticBannerWidget extends BaseWidget
{
    public function hasTab(): bool
    {
        return false;
    }

    public function getStructure(): array
    {
        return [
            'type' => 'banner',
            'method' => 'banner',
        ];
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