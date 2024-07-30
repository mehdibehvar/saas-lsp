<?php

namespace App\Modules\Survey\Http\Controllers\Admin;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Http\Controllers\Controller;
use App\Modules\Survey\DTOs\Admin\CreateSurveyItemDTO;
use App\Modules\Survey\DTOs\Admin\UpdateSurveyItemDTO;
use App\Modules\Survey\DTOs\Admin\UpdateSurveyOptionDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Entities\SurveyOption;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Validators\Admin\CreateSurveyItemValidator;
use App\Modules\Survey\Validators\Admin\UpdateSurveyItemValidator;
use Illuminate\Http\Request;

class SurveyItemController extends Controller
{
    public function list(Survey $survey)
    {
        $items = $survey->items()->with('options')->orderByRaw('-ord DESC')->get();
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
        $this->storeOption($survey, $surveyItem, $createSurveyItemDTO);

        if ($storeSurveyItemValidator->get('unique_id')) {
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(
                new AssignMediaToModelDTO(
                    uniqueId: $storeSurveyItemValidator->get('unique_id'),
                    entityId: $surveyItem->id,
                    entityType: $surveyItem->getMorphClass(),
                )
            );
        }

        return JsonResponse::success('سوال با موفقیت ذخیره شد', [
            'id' => $surveyItem->id,
        ]);
    }

    public function update(Survey $survey, Request $request)
    {
        $surveyItem = $survey->items()->findOrFail($request->get('id'));
        $updateSurveyItemValidator = UpdateSurveyItemValidator::validateOrFail($request->all());
        $updateSurveyItemDTO = UpdateSurveyItemDTO::fromRequest($updateSurveyItemValidator->all());
        $surveyItem->update($updateSurveyItemDTO->getUpdateData());
        $data = $this->updateOption($survey, $surveyItem, $updateSurveyItemDTO);

        return JsonResponse::success('سوال با موفقیت ویرایش شد', $data);
    }

    public function delete(Survey $survey, Request $request)
    {
        $item = $survey->items()->findOrFail($request->get('id'));
        $item->delete();

        return JsonResponse::success('حذف با موفقیت انجام شد');
    }

    private function storeOption($survey, $surveyItem, $createSurveyItemDTO)
    {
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
    }

    private function updateOption($survey, $surveyItem, $updateSurveyItemDTO): array
    {
        if ($surveyItem->type == SurveyItemType::MultipleChoice->value ||
            $surveyItem->type == SurveyItemType::DropdownList->value) {
            $options = $updateSurveyItemDTO->getOptions();
            foreach ($options as $option) {
                if (isset($option['id'])) {
                    $optionItem = $surveyItem->options()->find($option['id']);
                    $updateSurveyOptionDTO = UpdateSurveyOptionDTO::fromCollection($option);
                    $optionItem->update($updateSurveyOptionDTO->getUpdateData());
                } else {
                    $optionItem = new SurveyOption([
                        'survey_id' => $survey->id,
                        ...$option
                    ]);
                    $surveyItem->options()->save($optionItem);
                }
            }
            return [
                'options' => $surveyItem->options()->get(),
            ];
        }
        return [];
    }

    public function reorder(Survey $survey, Request $request)
    {
        $ids = $request->get('ids');
        foreach ($ids as $sortOrder => $id) {
            $surveyItem = SurveyItem::find($id);
            $surveyItem->ord = $sortOrder;
            $surveyItem->save();
        }
        return JsonResponse::success('مرتب سازی با موفقیت انجام شد');
    }
}
