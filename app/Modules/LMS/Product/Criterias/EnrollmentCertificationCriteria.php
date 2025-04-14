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

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Exceptions\Technical\CertificationException;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class EnrollmentCertificationCriteria implements CriteriaInterface
{
    public function __construct(
        private ?int $productId = null,
        private ?int $progressPercent = null,
        private ?int $enrollmentId = null,
    ) {
        if(count(array_filter(func_get_args())) === 0) {
            throw CertificationException::allParametersShouldNotBeNull();
        }
    }

    public function apply($model, RepositoryInterface $repository)
    {
        if ($this->enrollmentId) {
            return $model->where('id', $this->enrollmentId);
        }

        return $model
            ->where('entity_type', (new Product())->getTable())
            ->where('entity_id', $this->productId)
            ->where('progress_percent', '>=', $this->progressPercent)
        ;
    }
}
