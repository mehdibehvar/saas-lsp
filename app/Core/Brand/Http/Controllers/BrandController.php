<?php

namespace App\Core\Brand\Http\Controllers;

use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Enums\ContactInfoType;
use App\Core\Brand\Http\Filters\BrandFilter;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
//    private BrandRepository $brandRepository;
//    private function __construct()
//    {
//        dd(resolve(BrandRepository::class));
////        $this->brandRepository = ;
//    }

    public function list(Request $request)
    {
        $brands = (new BrandFilter)
            ->search($request->get('s'))
            ->latest()
            ->paginate();

        return WebResponse::view(
            'modules.core.brand.list',
            get_defined_vars()
        );
    }

    public function add(Request $request)
    {
        $contactTypes = ContactInfoType::cases();
        return WebResponse::view('modules.core.brand.add', compact('contactTypes'));
    }

    public function edit(Request $request, Brand $brand)
    {
        $contactTypes = ContactInfoType::cases();
        return WebResponse::view('modules.core.brand.edit', compact('brand', 'contactTypes'));
    }

    public function delete(Brand $brand)
    {
        $this->brandRepository->delete($brand->id);
        return JsonResponse::success('برند با موفقیت حذف شد.');
    }
}
