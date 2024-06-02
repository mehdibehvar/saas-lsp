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

use App\Core\Attachment\Entities\Attachment;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\BPMS\Events\ChangedTaskWorkflowState;
use App\Core\BPMS\Http\Filters\WorkflowFilter;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers;
use App\Core\BPMS\Validators\WorkflowUploadBannerValidator;
use App\Core\BPMS\Validators\WorkflowValidator;
use App\Core\Comment\Events\CommentCreated;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Http\Request;

class WorkflowController
{
    public function __construct(
        private MediaService $mediaService
    )
    {
    }

    public function list(Request $request)
    {
        $workflows = (new WorkflowFilter())
            ->with(['states' => static function ($query): void {
                $query->withCount('tasks');
            }, 'variables', 'manager'])
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate(config('pagination.default_per_page'))
        ;

        return WebResponse::view(
            'modules.bpms.workflow.list',
            compact('workflows')
        );
    }

    public function edit(Workflow $workflow, Request $request)
    {
        $workflow->load([
            'states',
            'variables' => static function ($query): void {
                $query->with(['state'])->orderBy('state_id')
                    ->orderByDesc('id')
                ;
            },
            'states.eventNotifications',
            'states.autoActions',
            'media'
        ]);
        $dispatchers          = Dispatchers::cases();
        $variableTypes        = WorkflowVariablesType::cases();
        $event                = BusinessEventUtil::getEvent(ChangedTaskWorkflowState::class);
        $conditions           = BusinessEventUtil::getConditions(ChangedTaskWorkflowState::class);
        $customVariableKeys   = BusinessEventUtil::getCustomVariableKeys(ChangedTaskWorkflowState::class);
        $columns              = $event->payload['columns'];
        $workflowStateEvents  = Event::query()
            ->whereIn('event', [
                UserRegistered::class, TopicCreated::class, CommentCreated::class,
                EnrolledHLMSCourse::class, EnrolledLMSProduct::class,
            ])
            ->pluck('name_fa', 'id')->toArray()
        ;
        $workflow->banner = $workflow->getFirstMediaUrl(MediaCollectionEnum::BANNER->value, MediaConversionEnum::MEDIUM_THUMBNAIL->value);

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
                'dispatchers',
                'variableTypes',
            )
        );
    }

    public function createOrUpdate(Request $request, Workflow $workflow)
    {
        $validator = WorkflowValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'type', 'allowed_initiators', 'workflow_manager', 'prevent_duplicates',
            'name_fa', 'name_en', 'max_duration', 'merge_finals_in_one_column',
        ]);

        $workflow->created_by ??= UserService::userId();
        $workflow->type                       = $data['type'];
        $workflow->name_fa                    = $data['name_fa'];
        $workflow->name_en                    = $data['name_en'];
        $workflow->max_duration               = $data['max_duration'] * 3600;
        $workflow->workflow_manager           = $data['workflow_manager'];
        $workflow->allowed_initiators         = $data['allowed_initiators'] ?? [];
        $workflow->merge_finals_in_one_column = isset($data['merge_finals_in_one_column']);
        $workflow->prevent_duplicates         = isset($data['prevent_duplicates']);
        $workflow->save();

        if ($validator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $validator->get('unique_id'),
                entityId: $workflow->id,
                entityType: 'bpms_workflows'
            ));
        }

        return JsonResponse::success(
            'فرایند با موفقیت ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', $workflow->getKey())]
        );
    }

    public function delete(Workflow $workflow)
    {
        $workflow->delete();

        return JsonResponse::success('فرایند با موفقیت حذف شد.');
    }

    public function toggleDefault(Workflow $workflow)
    {
        if ($workflow->is_default) {
            return JsonResponse::unprocessableEntity(
                sprintf(
                    'این ورکفلو هم اکنون ورکفلو پیشفرض در تایپ %s می باشد.',
                    $workflow->type->toPersian()
                )
            );
        }

        Workflow::query()
            ->where('id', '!=', $workflow->id)
            ->where('type', '=', $workflow->type)
            ->update(['is_default' => false])
        ;

        $workflow->is_default = true;
        $workflow->save();

        return JsonResponse::success(
            sprintf(
                'ورکفلو مورد نظر به عنوان ورکفلو پیشفرض در تایپ %s انتخاب شد.',
                $workflow->type->toPersian()
            )
        );
    }

    public function uploadBanner(Workflow $workflow, Request $request)
    {
        $validator = WorkflowUploadBannerValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $fileData                = json_decode($validator->get('banner'), true);
        $fileData['entity_type'] = $workflow->getMorphClass();
        $fileData['entity_id']   = $workflow->id;
        $banner                  = Attachment::createOrUpdate($fileData, $workflow->name_en);
        if (null === $banner) {
            return JsonResponse::unprocessableEntity('مشکلی رخ داده است، لطفا مجددا تلاش کنید.');
        }
        $workflow->banner_url = $banner->url;
        $workflow->save();
        $workflow->attachments()->sync($banner);

        return JsonResponse::success('بنر با موفقیت بارگزاری شد.');
    }
}
