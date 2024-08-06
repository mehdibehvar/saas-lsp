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

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Repositories\BaseRepository;

class WorkflowStateRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'          => '=',
        'workflow_id' => '=',
        'position'    => 'in',
        'name_en'     => 'like',
        'name_fa'     => 'like',
        'is_active'   => 'like',
        'order'       => 'like',
    ];

    public function model()
    {
        return WorkflowState::class;
    }

    public function firstMiddleState(Workflow $workflow): ?WorkflowState
    {
        return $workflow
            ->states
            ->where('position', '=', StatePosition::Middle)
            ->sortBy('id')
            ->first()
        ;
    }

    public function firstStartState(Workflow $workflow): ?WorkflowState
    {
        return $workflow
            ->states
            ->where('position', '=', StatePosition::Start)
            ->sortBy('id')
            ->first()
        ;
    }
}
