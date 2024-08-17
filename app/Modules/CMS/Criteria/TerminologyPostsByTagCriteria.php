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

namespace App\Modules\CMS\Criteria;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class TerminologyPostsByTagCriteria implements CriteriaInterface
{
    public function __construct(
        private ?string $tag = null
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        if (null === $this->tag) {
            return $model;
        }

        return $model
            ->whereHas('tags', function ($query): void {
                $query->where('slug', $this->tag);
            })
        ;
    }
}
