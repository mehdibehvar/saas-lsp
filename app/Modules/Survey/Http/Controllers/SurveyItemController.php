<?php

namespace App\Modules\Survey\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Validators\CreateSurveyItemValidator;
use App\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class SurveyItemController extends Controller
{
    public function list(Survey $survey)
    {
        $items = $survey->items()->get();
        return JsonResponse::success(msg: '', data: [
            'items' => $items
        ]);
    }

    public function add(Survey $survey, Request $request)
    {
        $storeSurveyItemValidator = CreateSurveyItemValidator::validateOrFail($request->all());
        $surveyItem = new SurveyItem($storeSurveyItemValidator->validated());
        $survey->items()->save($surveyItem);
        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد');
    }
}
