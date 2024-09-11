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

use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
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
            ->where('type', '=', PostType::Terminology)
            ->where('status', '=', PostStatus::Published)
            ->select(
                DB::raw('SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) BETWEEN "a" AND "z" THEN 1 ELSE 0 END) as total_count')
            )
            ->selectRaw($this->generateSelectLetters())
        ;
    }

    /**
     * Creating a list of English letters and creating a related SQL query.
     */
    private function generateSelectLetters(): string
    {
        $letters = range('a', 'z');
        $sql     = '';
        foreach ($letters as $letter) {
            $sql .= "SUM(CASE WHEN LOWER(LEFT(vocabulary_en, 1)) = '" . $letter . "' THEN 1 ELSE 0 END) as " . strtoupper($letter) . ', ';
        }

        return rtrim($sql, ', ');
    }
}
