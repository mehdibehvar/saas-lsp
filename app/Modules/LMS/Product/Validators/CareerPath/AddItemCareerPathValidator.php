<?php

namespace App\Modules\LMS\Product\Validators\CareerPath;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\CareerPathItemType;

class AddItemCareerPathValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'item_id' => 'required|numeric',
            'item_type' => 'required|string',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!CareerPathItemType::tryFrom($this->requestData['item_type'])) {
            $this->setError('نوع آیتم نادرست است');

            return true;
        }

        if ($this->requestData['item_type'] == CareerPathItemType::Product->value) {
            if (!Product::find($this->requestData['item_id'])) {
                $this->setError('محصول یافت نشد');

                return true;
            }
        }

        if ($this->requestData['item_type'] == CareerPathItemType::ProductItem->value) {
            if (!ProductItem::find($this->requestData['item_id'])) {
                $this->setError('آیتم محصول یافت نشد');

                return true;
            }
        }


        return false;
    }
}
