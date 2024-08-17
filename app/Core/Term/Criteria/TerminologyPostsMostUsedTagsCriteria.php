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

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class TerminologyPostsMostUsedTagsCriteria implements CriteriaInterface
{
    public function __construct()
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        //        if(null()) return  $model;
        return $model
            ->where([
                'type' => 'tag',
            ])
            ->withCount([
                'posts' => static function ($query): void {
                    $query->where('type', 'terminology');
                },
            ])
            ->orderBy('posts_count', 'desc')
            ->limit(7)
        ;
    }
}
