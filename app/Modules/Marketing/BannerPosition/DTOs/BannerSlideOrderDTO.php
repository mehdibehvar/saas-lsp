<?php

namespace App\Modules\Marketing\BannerPosition\DTOs;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;

class BannerSlideOrderDTO
{
    public function __construct(
        public readonly BannerPositionSlides $slide,
        public readonly int $newIndex,
    ) {
    }
}