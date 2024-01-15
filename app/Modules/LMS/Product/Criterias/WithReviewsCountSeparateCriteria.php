<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Product\Criterias;

use App\Modules\LMS\QC\Enums\ReviewStatus;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class WithReviewsCountSeparateCriteria implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        return $model->withCount([
            'reviews',
            'reviews as reviews_excellent' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', 5),
            'reviews as reviews_very_good' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', 4),
            'reviews as reviews_good' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', 3),
            'reviews as reviews_bad' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', 2),
            'reviews as reviews_very_bad' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', 1),
        ]);
    }
}
