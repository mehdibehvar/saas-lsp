<?php

namespace App\Core\Brand\Http\Controllers;

use App\Core\Brand\Enums\ContactInfoType;
use App\Core\Brand\Http\Filters\BrandFilter;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function __construct(private BrandRepository $brandRepository)
    {
    }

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

    public function edit(Request $request, int $id)
    {
        $brand = $this->brandRepository->find($id);
        $contactTypes = ContactInfoType::cases();
        return WebResponse::view('modules.core.brand.edit', compact('brand', 'contactTypes'));
    }

    public function delete(int $id)
    {
        $this->brandRepository->delete($id);
        return JsonResponse::success('برند با موفقیت حذف شد.');
    }
}
