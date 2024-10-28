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

namespace App\Core\BPMS\Criteria;

use App\Models\Contracts\BaseModelContract;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class TaskBelongsToEntityCriteria implements CriteriaInterface
{
    public function __construct(
        private BaseModelContract $entity
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->where('entity_type', '=', $this->entity->getMorphClass())
            ->where('entity_id', '=', $this->entity->id)
        ;
    }
}
