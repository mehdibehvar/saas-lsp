<?php

namespace App\Modules\Marketing\BannerPosition\Observers;


use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;

class BannerPositionSlideObserver
{
    public function __construct(public BannerPositionSlidesRepository $repository){}

    public function deleting(BannerPositionSlides $model)
    {
        $this->repository->decrementOrderAbove($model->banner_position_id, $model->sort_order);
    }
}
