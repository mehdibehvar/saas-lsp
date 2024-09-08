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
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class TerminologyStartWithWordCriteria implements CriteriaInterface
{
    public function __construct(
        private string $letter
    ) {
    }

    /**
     * Apply the condition that the vocabulary starts with a specific letter.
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
            ->where('vocabulary_en', 'like', $this->letter . '%')
        ;
    }
}
