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

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\DelayedActionType;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\BPMS\Events\ChangedTaskWorkflowState;
use App\Core\BPMS\Http\Transformers\DedicatedOwnerTransformer;
use App\Core\BPMS\Repositories\DedicatedOwnerRespository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\Comment\Events\CommentCreated;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventFetcher;
use App\Core\General\Services\BusinessEvent\EventVariableExtractor;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Enums\MediaTypeEnum;
use App\Core\Media\Enums\MimeTypeEnum;
use App\Core\Notify\Entities\PredefinedMessage;
use App\Core\Notify\Http\Transformers\V3\Admin\PredefinedMessageTransformer;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Events\UserRegistered;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Http\Request;

class EditWorkflowController
{
    public function edit(Workflow $workflow, Request $request)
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
            'states.eventNotifyConfigs',
            'states.autoActions',
            'media',
        ]);
        $ownerSelectors      = OwnerSelectorMap::forDistributionPlan();
        $datetimeSelectors   = DatetimeSelectorMap::cases();
        $variableTypes       = WorkflowVariablesType::cases();
        $delayedActionTypes  = DelayedActionType::cases();
        $event               = EventFetcher::fetchByClass(ChangedTaskWorkflowState::class);
        $conditions          = ActionConditions::getEventConditions(ChangedTaskWorkflowState::class);
        $customVariableKeys  = EventVariableExtractor::extractKeys(ChangedTaskWorkflowState::class);
        $targetUsers         = TargetUsers::getEventTargetUsers($event);
        $workflowStateEvents = Event::query()
            ->whereIn('event', [
                UserRegistered::class, TopicCreated::class, CommentCreated::class,
                EnrolledHLMSCourse::class, EnrolledLMSProduct::class,
            ])
            ->pluck('name_fa', 'id')->toArray()
        ;
        $dedicatedOwners = resolve(DedicatedOwnerRespository::class)
            ->getDedicatedOwnersWithOrdinations($workflow)
            ->groupBy(['entity_type', 'entity_id'])
        ;
        $dedicatedOwners = DedicatedOwnerTransformer::collection($request, $dedicatedOwners);
        $predefinedMessages = PredefinedMessage::query()
            ->where('entity_type', '=', $workflow->getMorphClass())
            ->where('entity_id', '=', $workflow->getKey())
            ->get()
        ;
        $predefinedMessages = (new PredefinedMessageTransformer($request))
            ->transformMany($predefinedMessages)
            ->toArray()
        ;
        $fileExtensions = MimeTypeEnum::getExtension();

        return WebResponse::view(
            'modules.bpms.workflow.form',
            compact(
                'customVariableKeys',
                'targetUsers',
                'workflow',
                'event',
                'workflowStateEvents',
                'conditions',
                'ownerSelectors',
                'datetimeSelectors',
                'variableTypes',
                'delayedActionTypes',
                'dedicatedOwners',
                'predefinedMessages',
                'fileExtensions',
            )
        );
    }
}
