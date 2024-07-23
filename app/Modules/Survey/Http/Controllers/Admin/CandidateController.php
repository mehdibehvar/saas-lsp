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

namespace App\Modules\Survey\Http\Controllers\Admin;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\Candidate;
use App\Modules\Survey\Http\Filters\CandidateFilter;
use App\Modules\Survey\Validators\Admin\CreateCandidateValidator;
use App\Modules\Survey\Validators\Admin\UpdateCandidateValidator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CandidateController extends Controller
{
    public array $candidateType;

    public function __construct()
    {
        $this->candidateType = [
            [
                'name'      => 'محصول آموزشی (ویدیویی)',
                'namespace' => (new LmsProduct())->table,
                'route'     => safe_route('lms.product.list'),
                'label'     => 'title',
            ],
            [
                'name'      => 'دوره آموزشی (HLMS)',
                'namespace' => (new Course())->table,
                'route'     => safe_route('hlms.course.list'),
                'label'     => 'name_fa',
            ],
            [
                'name'      => 'محصول فروشگاهی',
                'namespace' => (new ShopProduct())->table,
                'route'     => safe_route('shop.product.list'),
                'label'     => 'title_fa',
            ],
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function list(Request $request)
    {
        $candidates = (new CandidateFilter())
            ->select(['id', 'title', 'content', 'created_at'])
            ->search($request->get('s'))
            ->latest()
            ->paginate()
        ;

        return WebResponse::view('modules.survey.candidate.list', get_defined_vars());
    }

    public function add()
    {
        $users         = User::select(['id', 'display_name'])->latest()->get();
        $candidateType = $this->candidateType;

        return WebResponse::view('modules.survey.candidate.form-add', get_defined_vars());
    }

    public function create(Request $request)
    {
        $storeSurveyValidator = CreateCandidateValidator::validateOrFail($request->all());
        $candidate            = Candidate::create($storeSurveyValidator->validated());

        if ($storeSurveyValidator->get('unique_id')) {
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(
                new AssignMediaToModelDTO(
                    uniqueId: $storeSurveyValidator->get('unique_id'),
                    entityId: $candidate->id,
                    entityType: $candidate->getMorphClass(),
                )
            );
        }

        return JsonResponse::success('کاندیدا با موفقیت ذخیره شد');
    }

    public function edit(Candidate $candidate)
    {
        $users          = User::select(['id', 'display_name'])->latest()->get();
        $candidateType  = $this->candidateType;
        $selectedEntity = $candidate->entity;

        return WebResponse::view('modules.survey.candidate.form-edit', get_defined_vars());
    }

    public function update(Request $request, Candidate $candidate)
    {
        $updateCandidateValidators = UpdateCandidateValidator::validateOrFail($request->all());

        $candidate->update($updateCandidateValidators->validated());

        return JsonResponse::success('کاندیدا با موفقیت ذخیره شد');
    }

    public function delete(Candidate $candidate)
    {
        $candidate->delete();

        return WebResponse::redirectSuccess('survey.candidate.list', 'کاندیدا با موفقیت حذف شد.');
    }
}
