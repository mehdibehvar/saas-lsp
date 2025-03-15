<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Marketing\BannerPosition\Observers;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;

class BannerPositionSlideObserver
{
    public function __construct(
        public BannerPositionSlidesRepository $repository
    ) {
    }

    /**
     * @param BannerPositionSlides $model
     * @return void
     */
    public function updating(BannerPositionSlides $model): void
    {
        if (!$model->isDirty('is_active')) return;

        if ($model->is_active == 1) {
            $model->sort_order = $this->repository->getNextSortOrder(
                bannerPositionId: $model->banner_position_id
            );
        }

        if ($model->is_active == 0) {
            $this->repository->reorderItemsAfterPosition(
                bannerPositionId: $model->banner_position_id,
                sortOrder: $model->sort_order
            );
        }
    }

    public function deleting(BannerPositionSlides $model): void
    {
        $this->repository
            ->reorderItemsAfterPosition(
                bannerPositionId: $model->banner_position_id,
                sortOrder: $model->sort_order
            )
        ;
    }
}
