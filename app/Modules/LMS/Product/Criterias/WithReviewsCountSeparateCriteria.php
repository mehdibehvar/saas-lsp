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

use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class WithReviewsCountSeparateCriteria implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        $eager = ['reviews' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)];
        foreach (ReviewRate::cases() as $case) {
            $name = 'reviews as reviews_'.str($case->name)->snake()->value().'_count';
            $eager[$name] = fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', $case);
        }
        return $model->withCount($eager);
    }
}
