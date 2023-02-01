<?php

namespace Modules\Survey\Http\Controllers;

use App\Core\Access\Facades\AccessService;
use App\Modules\Survey\DTOs\CreateSurveyDTO;
use App\Modules\Survey\DTOs\UpdateSurveyDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Validators\CreateSurveyValidator;
use App\Modules\Survey\Validators\UpdateSurveyValidator;
use App\Services\ResponseFactory\WebResponse;
use Core\Access\Entities\Role;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Survey\Http\Filters\SurveyFilter;

class SurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function list(Request $request)
    {
        $surveys = (new SurveyFilter)
            ->select(['id', 'title', 'slug', 'type', 'status', 'created_at'])
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            //->byType($request->get('type'))
            ->with([
                //     'comments:id,entity_id,entity_type',
                //    'terms:id,name_fa',
                //    'user:id,display_name'
            ])
            ->latest()
            ->paginate();
        return WebResponse::appView('module.survey.list.list', get_defined_vars());
    }

    public function add()
    {
        $roles = AccessService::roles();
        return WebResponse::appView('module.survey.list.form-add', get_defined_vars());
    }

    public function create(Request $request)
    {
        $storeSurveyValidator = CreateSurveyValidator::validateOrFail($request->all());
        $createSurveyDTO = CreateSurveyDTO::fromRequest($storeSurveyValidator->validated());

        $survey = Survey::create($createSurveyDTO->getCreationData());
        return WebResponse::redirectSuccess('survey.list', 'پرسشنامه با موفقیت ثبت شد');
    }


    public function edit(Survey $survey)
    {
        $roles = AccessService::roles();
        return WebResponse::appView('module.survey.list.form-edit', get_defined_vars());
    }

    public function update(Request $request, Survey $survey)
    {

        $updateSurveyValidators = UpdateSurveyValidator::validateOrFail($request->all());
        $updateSurveyDTO = UpdateSurveyDTO::fromRequest($updateSurveyValidators->all());

        $survey->update($updateSurveyDTO->getUpdateData());

        return WebResponse::redirectWithParameter('survey.edit', $survey->id);
    }


    public function delete(Survey $survey)
    {
        $survey->delete();

        return WebResponse::redirectSuccess('survey.list', 'پرسشنامه با موفقیت حذف شد.');
    }

}
