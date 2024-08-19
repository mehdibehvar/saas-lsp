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

namespace App\Core\BPMS\Mappers;

use App\Core\BPMS\DTOs\StateDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\DelayedActionType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\General\Utilities\OrNull;
use Illuminate\Http\Request;

class StateMapper
{
    public static function requestMap(Workflow $workflow, Request $request): StateDTO
    {
        $data = new StateDTO(
            workflow     : $workflow,
            nameFa       : $request->get('name_fa'),
            nameEn       : $request->get('name_en'),
            position     : StatePosition::from($request->get('position')),
            maxDuration  : ((int) $request->get('max_duration')) * 3600,
            allowedOwners: $request->get('allowed_owners'),
            order        : (int) $request->get('order'),
        );
        $delayedActionType = OrNull::intOrNull($request->get('delayed_action_type'));
        $data->payload     = array_filter([
            'color' => $request->get('color'),
        ]);
        $data->docs              = html_anti_xss($request->get('docs')) ?? '';
        $data->maxDelayed        = ((int) $request->get('max_delayed_in_hour') ?? 0) * 3600;
        $data->delayedActionType = null !== $delayedActionType ? DelayedActionType::from($delayedActionType) : null;
        $data->isActive          = (bool) ($request->get('is_active') ?? false);

        return $data;
    }

    public static function entityMap(WorkflowState $state, StateDTO $stateData): WorkflowState
    {
        $state->workflow_id         = $stateData->workflow->id;
        $state->name_fa             = $stateData->nameFa;
        $state->name_en             = $stateData->nameEn;
        $state->position            = $stateData->position;
        $state->payload             = $stateData->payload;
        $state->docs                = $stateData->docs;
        $state->max_duration        = $stateData->maxDuration;
        $state->allowed_owners      = $stateData->allowedOwners;
        $state->is_active           = $stateData->isActive;
        $state->delayed_action_type = $stateData->delayedActionType;
        $state->max_delayed         = $stateData->maxDelayed;
        $state->order               = $stateData->order;

        return $state;
    }
}
