<?php

namespace App\Modules\Survey\Http\Controllers\Admin;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\Survey\DTOs\Admin\CreateSurveyDTO;
use App\Modules\Survey\DTOs\Admin\UpdateSurveyDTO;
use App\Modules\Survey\Entities\Candidate;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Entities\SurveyOption;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyType;
use App\Modules\Survey\Http\Filters\SurveyFilter;
use App\Modules\Survey\Validators\Admin\CreateSurveyValidator;
use App\Modules\Survey\Validators\Admin\UpdateSurveyValidator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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
            ->withCount(['items', 'answersheets'])
            ->latest()
            ->paginate();
        return WebResponse::view('modules.survey.list.list', get_defined_vars());
    }

    public function add(Request $request)
    {
        if (!$request->filled('type')
            || !in_array($request->get('type'), SurveyType::list()))
            abort(404);

        $roles = Position::select(['id', 'name_fa', 'name_en'])->get();
        if ($request->get('type') === SurveyType::SmartForm->toEnglish()) {
            $candidates = Candidate::all();
        }
        return WebResponse::view('modules.survey.list.form-add', get_defined_vars());
    }

    public function create(Request $request)
    {
        $storeSurveyValidator = CreateSurveyValidator::validateOrFail($request->all());
        $createSurveyDTO = CreateSurveyDTO::fromRequest($storeSurveyValidator->validated());

        $survey = Survey::create($createSurveyDTO->getCreationData());

        if ($survey->type == SurveyType::SmartForm->value) {
            $survey->candidates()->sync($createSurveyDTO->getCandidates());
        }

        if ($storeSurveyValidator->get('unique_id')) {
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(
                new AssignMediaToModelDTO(
                    uniqueId: $storeSurveyValidator->get('unique_id'),
                    entityId: $survey->id,
                    entityType: $survey->getMorphClass(),
                )
            );
        }

        return WebResponse::redirectSuccess('survey.list', 'پرسشنامه با موفقیت ثبت شد');
    }


    public function edit(Survey $survey)
    {
        $roles = Position::select(['id', 'name_fa', 'name_en'])->get();
        $surveyItemType = SurveyItemType::englishList();
        if ($survey->type === SurveyType::SmartForm->value) {
            $candidates = Candidate::all();
        }
        return WebResponse::view('modules.survey.list.form-edit', get_defined_vars());
    }

    public function update(Request $request, Survey $survey)
    {

        $updateSurveyValidators = UpdateSurveyValidator::validateOrFail($request->all());
        $updateSurveyDTO = UpdateSurveyDTO::fromRequest($updateSurveyValidators->all());

        $survey->update($updateSurveyDTO->getUpdateData());
        if ($survey->type == SurveyType::SmartForm->value) {
            $survey->candidates()->sync($updateSurveyDTO->getCandidates());
        }

        return WebResponse::redirectWithParameter('survey.edit', $survey->id);
    }


    public function delete(Survey $survey)
    {
        $survey->delete();

        return WebResponse::redirectSuccess('survey.list', 'پرسشنامه با موفقیت حذف شد.');
    }


    public function editScoring(Survey $survey, Request $request)
    {
        if ($survey->type == SurveyType::Quiz->value) {
            $survey->load('itemsByScore');
            return WebResponse::view('modules.survey.scoring.quiz', get_defined_vars());
        } else if ($survey->type == SurveyType::SmartForm->value) {
            $survey->load('candidates', 'itemsByCandidate');
            return WebResponse::view('modules.survey.scoring.smart-form', get_defined_vars());
        } else {
            abort(404);
        }
    }

    public function updateScoring(Survey $survey, Request $request)
    {
        if ($survey->type == SurveyType::Quiz->value) {
            $items = $request->get('items');
            foreach ($items as $id => $score) {
                $item = SurveyItem::find($id);
                $item->score = $score;
                $item->save();
            }
        } else if ($survey->type == SurveyType::SmartForm->value) {
            $options = $request->get('options');
            foreach ($options as $id => $candidates) {
                $option = SurveyOption::find($id);
                $option->candidates_values = collect($candidates)->values()->toArray();
                $option->save();
            }
        }

        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد');
    }

    public function builder(Survey $survey)
    {
        $surveyItemType = SurveyItemType::englishList();
        if ($survey->type === SurveyType::SmartForm->value) {
            $candidates = Candidate::all();
        }
        return WebResponse::view('modules.survey.builder.index', get_defined_vars());
    }

}
