<?php

namespace App\Core\Brand\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Brand\DTOs\BrandServiceDTO;
use App\Core\Brand\Entities\Brand;

class BrandService
{
    public function __construct(private BrandServiceDTO $brandServiceDTO)
    {

    }

    public function save(): Brand
    {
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
    }
}
