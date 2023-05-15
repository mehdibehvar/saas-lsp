<?php

namespace App\Modules\LMS\Product\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\CareerPath;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Filters\CareerPathsFilter;
use Illuminate\Http\Request;

class CareerPathController extends Controller
{
    public function index(Request $request)
    {
        $careerPathFilter = new CareerPathsFilter();
        $careerPaths = $careerPathFilter->search($request->get('s'))->paginate(config('pagination.default_per_page'));

        return WebResponse::view('modules.lms.career-path.list', compact('careerPaths'));
    }

    public function add(Request $request)
    {
        $careerPaths = CareerPath::all();
        $users = User::all();
        $products = Product::all();

        return WebResponse::view('modules.lms.career-path.add-form', compact('careerPaths', 'users', 'products'));
    }

    public function edit(Request $request, CareerPath $careerPath)
    {
        $careerPaths = CareerPath::all();
        $users = User::all();
        $products = Product::all();
        $storageApiKey = generateStorageJWTToken(auth()->id());


        return WebResponse::view('modules.lms.career-path.edit-form', get_defined_vars());
    }
}
