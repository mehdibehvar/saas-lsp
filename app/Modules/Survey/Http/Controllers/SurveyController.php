<?php

namespace Modules\Survey\Http\Controllers;

use App\Core\Access\Facades\AccessService;
use App\Modules\Survey\DTOs\CreateSurveyDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Validators\CreateSurveyValidator;
use App\Services\ResponseFactory\WebResponse;
use Core\Access\Entities\Role;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return WebResponse::appView('module.survey.list.list');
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
        return WebResponse::redirectSuccess('survey-list', 'Saved');
    }

}
