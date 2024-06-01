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

namespace App\Core\Location\Criterias;

use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class LocationSearchCriteria implements CriteriaInterface
{
    public function __construct(
        private readonly ?string $searchKey = null
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        if (null === $this->searchKey) {
            return $model;
        }

        return $model
            ->where(function (Builder $query): void {
                $query
                    ->orWhere('id', '=', $this->searchKey)
                    ->orWhere('name', 'LIKE', "%{$this->searchKey}%")
                    ->orWhere('name_en', 'LIKE', "%{$this->searchKey}%")
                ;
            })
        ;
    }
}
