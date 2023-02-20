<?php

namespace App\Modules\LMS\Product\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\CareerPath;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Filters\CareerPathsFilter;
use App\Modules\LMS\Product\Validators\CareerPath\SaveCareerPathValidator;
use Illuminate\Http\Request;

class CareerPathController extends Controller
{
    public function index(Request $request)
    {
        $careerPathFilter = new CareerPathsFilter();
        $careerPaths = $careerPathFilter->search($request->get('s'))->paginate(config('pagination.default_per_page'));

        return WebResponse::appView('module.lms.career-path.list', compact('careerPaths'));
    }

    public function add(Request $request)
    {
        $careerPaths = CareerPath::all();
        $users = User::all();
        $products = Product::all();

        return WebResponse::appView('module.lms.career-path.add-form', compact('careerPaths', 'users', 'products'));
    }

    public function edit(Request $request, CareerPath $careerPath)
    {
        $careerPaths = CareerPath::all();
        $users = User::all();
        $products = Product::all();

        $technicalProducts = $careerPath->technicalProducts();
        $functionalProducts = $careerPath->functionalProducts();
        $softSkillProducts = $careerPath->softSkillProducts();

        return WebResponse::appView('module.lms.career-path.add-form', compact('careerPath', 'careerPaths', 'users', 'technicalProducts', 'functionalProducts', 'softSkillProducts', 'products'));
    }

    public function save(Request $request)
    {
        $saveCareerPathValidator = SaveCareerPathValidator::validateOrFail($request->all());

        if (!is_null($saveCareerPathValidator->get('career_path_id'))) {
            $careerPath = CareerPath::find($saveCareerPathValidator->get('career_path_id'));
            $careerPath->update([
                'name_fa' => $saveCareerPathValidator->get('name_fa'),
                'name_en' => $saveCareerPathValidator->get('name_en'),
                'slug' => $saveCareerPathValidator->get('slug'),
                'days_to_complete' => $saveCareerPathValidator->get('days_to_complete'),
                'is_template' => $saveCareerPathValidator->get('is_template') == 'on'
            ]);

            return JsonResponse::success('بروزرسانی شد');
        }

        CareerPath::create([
            'name_fa' => $saveCareerPathValidator->get('name_fa'),
            'name_en' => $saveCareerPathValidator->get('name_en'),
            'slug' => $saveCareerPathValidator->get('slug'),
            'days_to_complete' => $saveCareerPathValidator->get('days_to_complete'),
            'is_template' => $saveCareerPathValidator->get('is_template') == 'on',
            'created_by' => UserService::userId(),
        ]);

        return JsonResponse::success('ایجاد شد');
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
}
