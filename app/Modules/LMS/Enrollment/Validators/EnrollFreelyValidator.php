<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\UserProductService;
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
        [$entityId, $type] = explode('-', $this->requestData['product_id']);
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
        $userProductService = new UserProductService();
        if ($userProductService->getEnrollment($this->entity, User::find($this->requestData['user_id']))) {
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
