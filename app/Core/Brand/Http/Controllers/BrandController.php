<?php

namespace App\Core\Brand\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Http\Filters\BrandFilter;
use App\Core\Brand\Validators\CreateOrUpdateBrandValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function list(Request $request)
    {
        $brands = (new BrandFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->latest()
            ->paginate();

        if ($request->ajax()){
            return JsonResponse::json('',200,[
                'brands'=> $brands,
            ]);
        }

        return WebResponse::view(
            'modules.core.brand.list',
            get_defined_vars()
        );
    }

    public function save(Request $request)
    {
        $storeBrandValidator = CreateOrUpdateBrandValidator::validateOrFail($request->all());
        $brandItem = $storeBrandValidator->validated();
        if ($request->filled('brand_id')) {
            $brand = Brand::find($request->get('brand_id'));
            $brand->update($brandItem);
        } else {
            $brand = Brand::create($brandItem);
        }

        $fileData = json_decode($storeBrandValidator->get('logo'), true);
        if ($fileData) {
            $fileData['entity_type'] = 'core_brands';
            $fileData['entity_id'] = $brand->getKey();
            $logo = Attachment::createOrUpdate($fileData, $brand->name_en);
            $brand->logo = $logo->url ?? null;
            $brand->save();
        }
        return JsonResponse::success('برند با موفقیت ذخیره شد.');
    }


    public function delete($id)
    {
        $brand = Brand::find($id);
        $brand->delete();
        return JsonResponse::success('برند با موفقیت حذف شد.');
    }
}
