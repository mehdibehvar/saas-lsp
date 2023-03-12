<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\CareerPath;
use App\Modules\LMS\Product\Validators\CareerPath\SaveCareerPathValidator;
use Illuminate\Http\Request;

class CareerPathController extends Controller
{

    public function saveInfo(Request $request)
    {
        $saveCareerPathValidator = SaveCareerPathValidator::fromRequest($request->all());
        if ($saveCareerPathValidator->hasErrors() or $saveCareerPathValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $saveCareerPathValidator->errors());
        }

        try {
            if (!is_null($saveCareerPathValidator->get('career_path_id'))) {
                $careerPath = CareerPath::find($saveCareerPathValidator->get('career_path_id'));
                $careerPath->update([
                    'name_fa' => $saveCareerPathValidator->get('name_fa'),
                    'name_en' => $saveCareerPathValidator->get('name_en'),
                    'slug' => $saveCareerPathValidator->get('slug'),
                    'days_to_complete' => $saveCareerPathValidator->get('days_to_complete'),
                ]);

                return JsonResponse::success('بروزرسانی شد');
            }

            CareerPath::create([
                'name_fa' => $saveCareerPathValidator->get('name_fa'),
                'name_en' => $saveCareerPathValidator->get('name_en'),
                'slug' => $saveCareerPathValidator->get('slug'),
                'days_to_complete' => $saveCareerPathValidator->get('days_to_complete'),
                'created_by' => UserService::userId(),
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('ایجاد شد');
    }

    public function show(Request $request, CareerPath $careerPath)
    {
        return JsonResponse::success('', [
            'slug' => $careerPath->slug,
            'name_fa' => $careerPath->name_fa,
            'name_en' => $careerPath->name_en,
            'description' => $careerPath->description,
            'notes' => $careerPath->notes,
            'days_to_complete' => $careerPath->days_to_complete,
            'meta' => $careerPath->meta,
            'created_by' => $careerPath->createdBy->id,
        ]);
    }

    public function addProduct(Request $request, CareerPath $careerPath)
    {
        if (!$request->has('product_id')) {
            return JsonResponse::unprocessableEntity('آیدی محصول اجباری است');
        }

        $careerPath->careerPaths()->create([
            'product_id' => $request->get('product_id'),
        ]);

        return JsonResponse::successfullyCreated('اضافه شد.');
    }

    public function removeProduct(Request $request, CareerPath $careerPath)
    {
        if (!$request->has('product_id')) {
            return JsonResponse::unprocessableEntity('آیدی محصول اجباری است');
        }

        $careerPath->delete();

        return JsonResponse::successfullyCreated('اضافه شد.');
    }

}
