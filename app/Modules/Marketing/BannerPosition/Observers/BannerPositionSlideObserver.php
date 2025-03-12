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

    public function updating(BannerPositionSlides $model): void
    {
        if ($model->isDirty('is_active') && $model->is_active == 1) {
            $lastOrder = $this->repository->getNextSortOrder((int) $model->banner_position_id);
            $model->sort_order = $lastOrder;
        }
    }

    public function deleting(BannerPositionSlides $model): void
    {
        $this->repository
            ->decrementOrderAbove(
                groupId: $model->banner_position_id,
                sortOrder: $model->sort_order
            )
        ;
    }
}
