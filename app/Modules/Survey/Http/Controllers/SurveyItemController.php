<?php

namespace App\Modules\Survey\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Survey\DTOs\CreateSurveyItemDTO;
use App\Modules\Survey\DTOs\UpdateSurveyItemDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Entities\SurveyOption;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Validators\CreateSurveyItemValidator;
use App\Modules\Survey\Validators\UpdateSurveyItemValidator;
use App\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class SurveyItemController extends Controller
{
    public function list(Survey $survey)
    {
        $items = $survey->items()->with('options')->get();
        return JsonResponse::success(msg: '', data: [
            'items' => $items
        ]);
    }

    public function add(Survey $survey, Request $request)
    {
        $storeSurveyItemValidator = CreateSurveyItemValidator::validateOrFail($request->all());
        $createSurveyItemDTO = CreateSurveyItemDTO::fromRequest($storeSurveyItemValidator->all());

        $surveyItem = new SurveyItem($createSurveyItemDTO->getCreationData());
        $survey->items()->save($surveyItem);

        if ($surveyItem->type == SurveyItemType::MultipleChoice->value ||
            $surveyItem->type == SurveyItemType::DropdownList->value) {
            foreach ($createSurveyItemDTO->getOptions() as $option) {
                $optionItem = new SurveyOption([
                    'survey_id' => $survey->id,
                    ...$option
                ]);
                $surveyItem->options()->save($optionItem);
            }
        }

        return JsonResponse::success('سوال با موفقیت ذخیره شد', [
            'id' => $surveyItem->id,
        ]);
    }

    public function update(Survey $survey, Request $request)
    {
        $item = $survey->items()->findOrFail($request->get('id'));
        $updateSurveyItemValidator = UpdateSurveyItemValidator::validateOrFail($request->all());
        $updateSurveyItemDTO = UpdateSurveyItemDTO::fromRequest($updateSurveyItemValidator->all());
        $item->update($updateSurveyItemDTO->getUpdateData());
        return JsonResponse::success('سوال با موفقیت ویرایش شد');
    }

    public function delete(Survey $survey, Request $request)
    {
        $item = $survey->items()->findOrFail($request->get('id'));
        $item->delete();

        return JsonResponse::success('حذف با موفقیت انجام شد');
    }
}
