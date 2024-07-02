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
use App\Core\BPMS\Http\Filters\WorkflowFilter;
use App\Core\BPMS\Validators\WorkflowUploadBannerValidator;
use App\Core\BPMS\Validators\WorkflowValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowController
{
    public function __construct(
        private MediaService $mediaService
    ) {
    }

    public function list(Request $request)
    {
        $workflows = (new WorkflowFilter())
            ->with([
                'states' => static function ($query): void {
                    $query->withCount('tasks');
                },
                'variables',
                'manager',
            ])
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate(config('pagination.default_per_page'))
        ;

        return WebResponse::view(
            'modules.bpms.workflow.list',
            compact('workflows')
        );
    }

    public function createOrUpdate(Request $request, Workflow $workflow)
    {
        $validator         = WorkflowValidator::validateOrFail($request->all());
        $duplicatePossible = (bool) $validator->get('prevent_duplicates', false);
        $workflow->created_by ??= Auth::id();
        $workflow->type                       = $validator->get('type');
        $workflow->name_fa                    = $validator->get('name_fa');
        $workflow->name_en                    = $validator->get('name_en');
        $workflow->max_duration               = $validator->get('max_duration') * 60 * 60;
        $workflow->workflow_manager           = $validator->get('workflow_manager');
        $workflow->allowed_initiators         = $validator->get('allowed_initiators');
        $workflow->merge_finals_in_one_column = (bool) $validator->get('merge_finals_in_one_column', false);
        $workflow->prevent_duplicates         = !$duplicatePossible;
        $workflow->save();

        if ($validator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $validator->get('unique_id'),
                entityId: $workflow->id,
                entityType: $workflow->getMorphClass()
            ));
        }

        return JsonResponse::success(
            'فرایند با موفقیت ذخیره شد.',
            [
                'backUrl' => route('bpms.workflow.edit', $workflow->getKey()),
            ]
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
            ->update([
                'is_default' => false,
            ])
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
