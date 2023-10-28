<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;

class CartValidator extends EntityValidator
{
    private array $acceptedRelations = [
        'coupon',
        'shopProductItems',
        'lmsProductItems',
        'hlmsCourseItems',
        'shopProductItems.coupon',
        'lmsProductItems.coupon',
        'hlmsCourseItems.coupon',
        'shopProductItems.additive',
        'shopProductItems.variant',
        'shopProductItems.variant.attribute',
        'shopProductItems.variant.value',
        'shopProductItems.entity',
        'lmsProductItems.entity',
        'hlmsCourseItems.entity',
        'shopProductItems.entity.images.attachment',
    ];

    public function rules(): array
    {
        return [
            'with' => 'nullable|string'
        ];
    }

    public function hasCustomError(): bool
    {
        $with = $this->getWith();

        foreach ($with as $item){
            if(!in_array($item, $this->acceptedRelations)){
                $this->setError('with معتبر نیست');

                return true;
            }
        }

        return false;
    }

    public function getWith(): array
    {
        return json_decode($this->requestData['with'] ?? '', true) ?? [];
    }
}
