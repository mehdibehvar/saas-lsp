<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Product\Entities\Product;
use App\Core\User\Entities\User;
use Carbon\Carbon;

class EnrollmentService
{
    private int $payAmount = 0;
    private bool $forceFree = false;
    private ?Carbon $createdAt = null;
    private ?int $cartId = null;

    public function __construct(
        private Product|ProductItem|HlmsCourse $entity,
        private User                           $user,
        private EnrollmentType                 $enrollmentType)
    {

    }

    public function save(): Enrollment
    {
        $enrollment = $this->enroll($this->entity, $this->enrollmentType);

        $this->enrollGiftsOfEntity();

        return $enrollment;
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

    public function setCreatedAt(Carbon $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    public function setCartId(int $cartId): self
    {
        if ($payAmount <= 0) {
            throw new \InvalidArgumentException('Cart id can not be under 0');
        }

        $this->cartId = $cartId;

        return $this;
    }

    public function getCartId(): ?int
    {
        return $this->cartId;
    }

    private function enroll(Product|ProductItem|HlmsCourse $entity, EnrollmentType $enrollmentType): Enrollment
    {
        if (Enrollment::haveAlreadyEnrolled($entity, $this->user)) {
            throw EnrollmentApplicationException::alreadyEnrolled();
        }

        $enrollment = new Enrollment();
        $enrollment->type = $enrollmentType;
        $enrollment->pay_amount = $this->payAmount;
        $enrollment->user()->associate($this->user);
        $enrollment->entity_type = $this->entity->getMorphClass();
        $enrollment->entity_id = $this->entity->id;
        $enrollment->access_percent = 100;
        $enrollment->cart_id = $this->cartId;
        $enrollment->is_active = true;
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->created_at = $created_at ?? Carbon::now();

        $enrollment->save();

        return $enrollment;
    }

    private function enrollGiftsOfEntity(): bool
    {
        if (empty($this->entity->gift_products)) {
            return false;
        }

        $products = $entity->gift_products['products'] ?? [];
        $productItems = $entity->gift_products['product_item'] ?? [];

        foreach ($products as $productId) {
            $product = Product::find($productId);
            $this->setPayAmount(0);
            $this->enroll($product, $this->user, EnrollmentType::Product);
        }

        foreach ($productItems as $itemId) {
            $productItem = ProductItem::find($itemId);
            $this->enroll($productItem, $this->user, EnrollmentType::Chapter);
        }
    }
}
