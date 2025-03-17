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

class BannerPositionSlideObserver
{
    public function updating(BannerPositionSlides $model): void
    {
        if (!$model->isDirty('is_active')) return;

        if ($model->is_active == 1) $model->sort_order = $model::findNextSortPositionFor([
            "banner_position_id" => $model->banner_position_id,
            "is_active" => true,
        ]);

        if ($model->is_active == 0) $model->reorderItemsAfterPosition();
    }
}
