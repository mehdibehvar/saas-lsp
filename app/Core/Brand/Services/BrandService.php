<?php

namespace App\Core\Brand\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Brand\DTOs\BrandServiceDTO;
use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Exceptions\Business\BrandApplicationException;

class BrandService
{
    public function __construct(private BrandServiceDTO $brandServiceDTO)
    {

    }

    public function save(): Brand
    {
        if($this->brandServiceDTO->getBrandId()){
            return $this->update();
        }

        return $this->create();

    }

    private function update(): Brand
    {
        $brand = Brand::query()->find($this->brandServiceDTO->getBrandId());
        if(!$brand){
           throw BrandApplicationException::brandNotFound();
        }


//        $brand->update($brandItem);

        $brand->refresh();

        return $brand;
    }

    private function create(): Brand
    {
        $brand = Brand::create($brandItem);
    }

    private function uploadLogo(): Attachment
    {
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
