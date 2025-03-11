<?php

namespace App\Modules\Marketing\BannerPosition\Observers;


use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;

class BannerPositionSlideObserver
{
    public function __construct(public BannerPositionSlidesRepository $repository){}

    public function deleting(BannerPositionSlides $model): void
    {
        $this->repository
            ->setCurrentItem($model);

        $this->repository
            ->decrementOrderAbove(
                groupId: $model->banner_position_id,
                sortOrder: $model->sort_order
            );
    }
}
