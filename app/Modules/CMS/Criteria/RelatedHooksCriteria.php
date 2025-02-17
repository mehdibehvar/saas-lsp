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

use Illuminate\Http\Request;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class RelatedHooksCriteria implements CriteriaInterface
{

    /**
     * Create a new RelatedHooksCriteria instance.
     *
     * @param Request $request The HTTP request instance
     */
    public function __construct(
        private readonly Request $request
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $terms = $this->request->get('terms', []);

        return $model
            ->where('cms_hooks.deleted_at', null)
            ->join('termmables', 'cms_hooks.id', '=', 'termmables.entity_id')
            ->whereIn('termmables.term_id', $terms)
            ->where('termmables.entity_type', 'cms_hooks');
    }
}
