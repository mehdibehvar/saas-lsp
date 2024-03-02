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

namespace App\Modules\LMS\Faculty\Criterias;

use Illuminate\Support\Facades\DB;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class FacultyCountAndProductCountByTypeCriteria implements CriteriaInterface
{
    public function __construct(private array $types)
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->join('lms_products', 'lms_products.id', 'lms_product_faculty.product_id')
            ->select('lms_products.type as product_type', 'lms_product_faculty.type', DB::raw('COUNT(*) as count'))
            ->groupBy('lms_products.type', 'lms_product_faculty.type')
            ->where('is_on_sale', true)
            ->whereIn('lms_products.type', $this->types);
    }
}
