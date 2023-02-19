<?php

namespace App\Modules\Survey\Http\Controllers;

use App\Core\Access\Facades\AccessService;
use App\Modules\Survey\DTOs\CreateSurveyDTO;
use App\Modules\Survey\DTOs\UpdateSurveyDTO;
use App\Modules\Survey\Entities\Candidate;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Http\Filters\CandidateFilter;
use App\Modules\Survey\Validators\CreateCandidateValidator;
use App\Modules\Survey\Validators\CreateSurveyValidator;
use App\Modules\Survey\Validators\UpdateCandidateValidator;
use App\Modules\Survey\Validators\UpdateSurveyValidator;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Access\Entities\Role;
use App\Core\User\Entities\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\Survey\Http\Filters\SurveyFilter;

class CandidateController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function list(Request $request)
    {
        $candidates = (new CandidateFilter)
            ->select(['id', 'title', 'content', 'created_at'])
            ->search($request->get('s'))
            ->latest()
            ->paginate();

        return WebResponse::appView('module.survey.candidate.list', get_defined_vars());
    }

    public function add()
    {
        $users = User::select(['id', 'display_name'])->latest()->get();
        return WebResponse::appView('module.survey.candidate.form-add', get_defined_vars());
    }

    public function create(Request $request)
    {
        $storeSurveyValidator = CreateCandidateValidator::validateOrFail($request->all());
        $candidate = Candidate::create($storeSurveyValidator->validated());

        return JsonResponse::success('کاندیدا با موفقیت ذخیره شد');
    }


    public function edit(Candidate $candidate)
    {
        $users = User::select(['id', 'display_name'])->latest()->get();
        return WebResponse::appView('module.survey.candidate.form-edit', get_defined_vars());
    }

    public function update(Request $request, Candidate $candidate)
    {

        $updateCandidateValidators = UpdateCandidateValidator::validateOrFail($request->all());

        $candidate->update($updateCandidateValidators->validated());

        return WebResponse::redirectWithParameter('survey.candidate.edit', $candidate->id);
    }


    public function delete(Candidate $candidate)
    {
        $candidate->delete();

        return WebResponse::redirectSuccess('survey.candidate.list', 'کاندیدا با موفقیت حذف شد.');
    }

}
