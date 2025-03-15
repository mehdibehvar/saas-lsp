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

namespace App\Modules\LMS\Product\Criterias;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class CertificationActionCriteria implements CriteriaInterface
{
    public function __construct(
        private ?int $productId = null,
        private ?int $progressPercent = null,
        private ?int $enrollmentId = null,
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        if ($this->enrollmentId) {
            return $model->where('id', $this->enrollmentId);
        }

        return $model
            ->where('entity_type', 'lms_products')
            ->where('entity_id', $this->productId)
            ->where('progress_percent', '>=', $this->progressPercent)
        ;
    }
}
