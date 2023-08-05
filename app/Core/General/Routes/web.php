<?php

use App\Core\General\Enums\EntityType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

Route::post('app/general/fetchEntities', function (Request $request) {
    $type = EntityType::find($request->get('entity_type'));
    if (! $type) {
        return JsonResponse::json('', Response::HTTP_OK, ['html' => '']);
    }

    return JsonResponse::json('', Response::HTTP_OK, [
        'html' => WebResponse::viewRender(
            'Component::dynamic-inputs',
            ['inputs' => $type->getInputs($request->get('name'))]
        ),
    ]);
})->name('general.fetchEntities');

Route::get('app/general/get-available-for-purchase', function (Request $request) {
    $searchKey = $request->get('s');

    $data = [];
    $lmsProducts = LmsProduct::query()
        ->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('title', 'LIKE', "%$searchKey%");
        })->get(['title', 'id'])->toArray();
    foreach ($lmsProducts as $lmsProduct) {
        $lmsProduct['table'] = 'lms_products';
        $lmsProduct['table_fa'] = 'دوره آموزشی';
        $data[] = $lmsProduct;
    }
    $hlmsCourses = HLMSCourse::query()
        ->select(['id', 'name_fa as title'])
        ->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('name_fa', 'LIKE', "%$searchKey%");
        })->get(['title', 'id'])->toArray();
    foreach ($hlmsCourses as $hlmsCourse) {
        $hlmsCourse['table'] = 'hlms_courses';
        $hlmsCourse['table_fa'] = 'دوره آموزشی HLMS';
        $data[] = $hlmsCourse;
    }
    $surveyItems = SurveyItem::query()
        ->where('type', '=', SurveyItemType::Payment->value)
        ->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('title', 'LIKE', "%$searchKey%");
        })->get(['title', 'id'])->toArray();
    foreach ($surveyItems as $surveyItem) {
        $surveyItem['table'] = 'survey_items';
        $surveyItem['table_fa'] = 'پرسشنامه';
        $data[] = $surveyItem;
    }
    $shopProducts = ShopProduct::query()
        ->select(['id', 'title_fa as title'])
        ->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('title_fa', 'LIKE', "%$searchKey%");
        })->get(['title', 'id'])->toArray();
    foreach ($shopProducts as $shopProduct) {
        $shopProduct['table'] = 'shop_products';
        $shopProduct['table_fa'] = 'محصول فروشگاه';
        $data[] = $shopProduct;
    }

    return JsonResponse::success('', compact('data'));
})->name('getAvailableForPurchase');
