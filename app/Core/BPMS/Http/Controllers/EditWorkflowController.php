<?php

declare(strict_types=1);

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

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\DelayedActionType;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\BPMS\Events\ChangedTaskWorkflowState;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\Comment\Events\CommentCreated;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Events\UserRegistered;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\Support\Events\TopicCreated;

class EditWorkflowController
{
    public function edit(Workflow $workflow)
    {
        $workflow->load([
            'states' => static function ($query): void {
                $query->orderBy('order');
            },
            'variables' => static function ($query): void {
                $query->with(['state'])->orderBy('state_id')
                    ->orderByDesc('id')
                ;
            },
            'states.eventNotifications',
            'states.autoActions',
            'media',
        ]);
        $ownerSelectors      = OwnerSelectorMap::cases();
        $datetimeSelectors   = DatetimeSelectorMap::cases();
        $variableTypes       = WorkflowVariablesType::cases();
        $delayedActionTypes  = DelayedActionType::cases();
        $event               = BusinessEventUtil::getEvent(ChangedTaskWorkflowState::class);
        $conditions          = BusinessEventUtil::getConditions(ChangedTaskWorkflowState::class);
        $customVariableKeys  = BusinessEventUtil::getCustomVariableKeys(ChangedTaskWorkflowState::class);
        $columns             = $event->payload['columns'];
        $workflowStateEvents = Event::query()
            ->whereIn('event', [
                UserRegistered::class, TopicCreated::class, CommentCreated::class,
                EnrolledHLMSCourse::class, EnrolledLMSProduct::class,
            ])
            ->pluck('name_fa', 'id')->toArray()
        ;
        $workflow->banner = $workflow->getFirstMediaUrl(
            MediaCollectionEnum::BANNER->value,
            MediaConversionEnum::MEDIUM_THUMBNAIL->value
        );

        $positions = Position::query()
            ->whereIn('name_en', array_merge(...$workflow->states->pluck('allowed_owners')->toArray()))
            ->get(['name_fa', 'name_en'])
        ;

        return WebResponse::view(
            'modules.bpms.workflow.form',
            compact(
                'customVariableKeys',
                'columns',
                'workflow',
                'event',
                'workflowStateEvents',
                'conditions',
                'positions',
                'ownerSelectors',
                'datetimeSelectors',
                'variableTypes',
                'delayedActionTypes',
            )
        );
    }
}
