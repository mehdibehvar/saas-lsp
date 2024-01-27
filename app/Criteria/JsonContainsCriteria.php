<?php

declare (strict_types = 1);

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

namespace App\Criteria;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class JsonContainsCriteria implements CriteriaInterface
{
    public function __construct(
        private string $column,
        private array | string $expr,
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model->whereJsonContains(
            $this->column,
            $this->expr
        );
    }
}
