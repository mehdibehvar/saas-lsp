<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use function PHPUnit\Framework\matches;

class EnrollFreelyValidator extends EntityValidator
{
    public EnrollmentType $enrollmentType = EnrollmentType::Product;
    private $entity;

    public function rules(): array
    {
        return [
            'product_id' => 'required',
            'user_id' => 'required|exists:users,id',
            'pay_amount' => 'nullable|numeric',
            'description' => 'required|min:10',
            'check' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        [$entityId, $type] = explode('-', $this->requestData['product_id'][0]);
        $entityType = match ($type) {
            'product' => Product::class,
            'product_item', 'session' => ProductItem::class,
        };

        $this->enrollmentType = match ($type) {
            'product' => EnrollmentType::Product,
            'product_item' => EnrollmentType::Chapter,
            'session' => EnrollmentType::Session,
        };

        if ($entityType == Product::class) {
            $this->entity = Product::find($entityId);
        } elseif ($entityType == ProductItem::class) {
            $this->entity = ProductItem::find($entityId);
        }

        if (Enrollment::exists($this->requestData['user_id'][0], $entityId, $entityType)) {
            $this->setError("این کاربر قبلا در محصول {$this->entity->title} ثبت نام شده است.");

            return true;
        }


        return false;
    }

    public function getEntity()
    {
        return $this->entity;
    }
}
