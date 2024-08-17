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

use Illuminate\Support\Facades\DB;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class TerminologyPostsCountsCriteria implements CriteriaInterface
{
    /**
     * Apply a query to get the number of posts for each English letter in the Terminology post type.
     *
     * @param mixed $model
     *
     * @return mixed
     */
    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->select(
                DB::raw('SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) BETWEEN "a" AND "z" THEN 1 ELSE 0 END) as total_count')
            )
            ->selectRaw('
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "a" THEN 1 ELSE 0 END) as A,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "b" THEN 1 ELSE 0 END) as B,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "c" THEN 1 ELSE 0 END) as C,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "d" THEN 1 ELSE 0 END) as D,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "e" THEN 1 ELSE 0 END) as E,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "f" THEN 1 ELSE 0 END) as F,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "g" THEN 1 ELSE 0 END) as G,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "h" THEN 1 ELSE 0 END) as H,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "i" THEN 1 ELSE 0 END) as I,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "j" THEN 1 ELSE 0 END) as J,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "k" THEN 1 ELSE 0 END) as K,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "l" THEN 1 ELSE 0 END) as L,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "m" THEN 1 ELSE 0 END) as M,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "n" THEN 1 ELSE 0 END) as N,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "o" THEN 1 ELSE 0 END) as O,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "p" THEN 1 ELSE 0 END) as P,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "q" THEN 1 ELSE 0 END) as Q,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "r" THEN 1 ELSE 0 END) as R,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "s" THEN 1 ELSE 0 END) as S,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "t" THEN 1 ELSE 0 END) as T,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "u" THEN 1 ELSE 0 END) as U,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "v" THEN 1 ELSE 0 END) as V,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "w" THEN 1 ELSE 0 END) as W,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "x" THEN 1 ELSE 0 END) as X,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "y" THEN 1 ELSE 0 END) as Y,
        SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = "z" THEN 1 ELSE 0 END) as Z
    ')
        ;
    }
}
