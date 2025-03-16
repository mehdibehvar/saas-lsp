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

namespace App\Core\Term\Criteria;

use Illuminate\Http\Request;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class FilterTypeAndModuleCriteria implements CriteriaInterface
{
    /**
     * Create a new FilterTypeAndModuleCriteria instance.
     *
     * @param Request $request The HTTP request instance
     */
    public function __construct(
        private readonly Request $request
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $type   = $this->request->get('type', null);
        $module = $this->request->get('module', null);

        if (empty($type) || empty($module)) {
            return $model;
        }

        return $model->where([
            'type'   => $type,
            'module' => $module,
        ]);
    }
}
