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

use App\Core\BPMS\DTOs\WorkflowDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Utilities\OrNull;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;

class WorkflowMapper
{
    public static function requestMap(Request $request, User $creator): WorkflowDTO
    {
        $workflowData = new WorkflowDTO(
            creator: $creator,
            type   : WorkflowType::from($request->get('type')),
            nameEn : $request->get('name_en'),
            nameFa : $request->get('name_fa'),
        );
        $workflowData->maxDuration       = ((int) $request->get('max_duration')) * 60 * 60;
        $workflowData->workflowManager   = OrNull::intOrNull($request->get('workflow_manager'));
        $workflowData->allowedInitiators = $request->get('allowed_initiators');
        $workflowData->mergeFinalColumns = (bool) $request->get('merge_finals_in_one_column', false);
        $duplicatePossible               = (bool) $request->get('prevent_duplicates', false);
        $workflowData->preventDuplicates = !$duplicatePossible;
        $workflowData->fixCallConflict   = (bool) $request->get('fix_call_conflict', false);
        $workflowData->welcomeMessage    = $request->get('welcome_message') ?? '';

        return $workflowData;
    }

    public static function entityMap(Workflow $workflow, WorkflowDTO $workflowData): Workflow
    {
        $workflow->created_by ??= $workflowData->creator->id;
        $workflow->type                       = $workflowData->type;
        $workflow->name_fa                    = $workflowData->nameFa;
        $workflow->name_en                    = $workflowData->nameEn;
        $workflow->max_duration               = $workflowData->maxDuration;
        $workflow->workflow_manager           = $workflowData->workflowManager;
        $workflow->allowed_initiators         = $workflowData->allowedInitiators;
        $workflow->merge_finals_in_one_column = $workflowData->mergeFinalColumns;
        $workflow->prevent_duplicates         = $workflowData->preventDuplicates;
        $workflow->fix_call_conflict          = $workflowData->fixCallConflict;
        $workflow->welcome_message            = $workflowData->welcomeMessage;

        return $workflow;
    }
}
