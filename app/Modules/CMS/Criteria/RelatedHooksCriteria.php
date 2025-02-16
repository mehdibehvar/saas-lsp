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

class RelatedHooksCriteria implements CriteriaInterface
{
    public function __construct(
        private array $terms
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        dd(request()->all());

        return $model
            ->where('cms_hooks.deleted_at', null)
            ->join('termmables', 'cms_hooks.id', '=', 'termmables.entity_id')
            ->whereIn('termmables.term_id', $this->terms)
            ->where('termmables.entity_type', 'cms_hooks')
            ->groupBy('cms_hooks.id')
            ->orderBy('created_at', 'DESC')
        ;
    }
}
