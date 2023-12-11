<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use App\Modules\HLMS\Entities\Course as HlmsCourse;

class EnrollmentService
{
    private int $payAmount = 0;
    private bool $forceFree = false;
    private ?Carbon $paidAt = null;
    private ?int $cartId = null;
    private ?string $description = null;

    public function __construct(
        private Product|ProductItem|HlmsCourse $entity,
        private User                           $user,
        private EnrollmentType                 $enrollmentType)
    {

    }

    public function save(): Enrollment
    {
        $enrolled = $this->enroll($this->entity, $this->enrollmentType);

        $this->enrollGiftsOfEntity($enrolled);

        return $enrolled;
    }

    public function setPayAmount(int $payAmount): self
    {
        if ($payAmount < 0) {
            throw new \InvalidArgumentException('Pay amount can not be under 0');
        }

        $this->payAmount = $payAmount;

        return $this;
    }

    public function getPayAmount(): int
    {
        return $this->payAmount;
    }

    public function setForceFree(bool $forceFree): self
    {
        $this->forceFree = $forceFree;

        return $this;
    }

    public function getForceFree(): bool
    {
        return $this->forceFree;
    }

    public function setPaidAt(Carbon $paidAt): self
    {
        $this->paidAt = $paidAt;

        return $this;
    }

    public function getPaidAt(): ?Carbon
    {
        return $this->paidAt;
    }

    public function setCartId(int $cartId): self
    {
        if ($cartId <= 0) {
            throw new \InvalidArgumentException('Cart id can not be under 0');
        }

        $this->cartId = $cartId;

        return $this;
    }

    public function getCartId(): ?int
    {
        return $this->cartId;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    private function enroll(Product|ProductItem|HlmsCourse $entity, EnrollmentType $enrollmentType, Enrollment $giftSource = null): Enrollment
    {
        if (Enrollment::haveAlreadyEnrolled($entity, $this->user)) {
            throw EnrollmentApplicationException::alreadyEnrolled();
        }

        $data = [
            'type' => $enrollmentType,
            'pay_amount' => $this->getPayAmount(),
            'user_id' => $this->user->id,
            'entity_type' => $entity->getMorphClass(),
            'entity_id' => $entity->id,
            'access_percent' => 100,
            'cart_id' => $this->getCartId(),
            'is_active' => true,
            'hash' => EnrollmentHashGenerator::generate(),
            'description' => $this->getDescription(),
            'support_expiration_date' => Carbon::now()->addYear(),
            'created_at' => $this->getPaidAt() ?? Carbon::now(),
        ];

        if($giftSource){
            $data['payload'] = json_encode([
                'gift_because_of' => $giftSource->id,
                'gift_source' => $entity->getMorphClass(),
            ]);
        }

        return Enrollment::query()->create($data);
    }

    private function enrollGiftsOfEntity(Enrollment $mainEnrollment): bool
    {
        if (empty($this->entity->gift_products)) {
            return false;
        }

        $products = $this->entity->gift_products['products'] ?? [];
        $productItems = $this->entity->gift_products['product_items'] ?? [];

        foreach ($products as $productId) {
            $product = Product::find($productId);
            $this->setPayAmount(0);
            $this->enroll($product, EnrollmentType::Product, $mainEnrollment);
        }

        foreach ($productItems as $itemId) {
            $productItem = ProductItem::find($itemId);
            $this->setPayAmount(0);
            $this->enroll($productItem, EnrollmentType::Chapter, $mainEnrollment);
        }

        return true;
    }
}
