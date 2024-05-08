<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\Brand\Repositories\BrandRepository;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HlmsCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    private int $payAmount = 0;

    private bool $forceFree = false;

    private ?Carbon $paidAt = null;

    private ?int $cartId = null;

    private ?string $description = null;
    
    private array $payload = [];

    private ?int $createdBy = null;

    private BrandRepository $brandRepository;

    public function __construct(
        private HlmsCourse|Product|ProductItem $entity,
        private User $user,
        private EnrollmentType $enrollmentType,
    ) {
        $this->brandRepository = resolve(BrandRepository::class);
    }

    public function save(): Enrollment
    {
        DB::beginTransaction();
        try {
            $data = $this->prepareDataForEnrollment();

            $enrolled = $this->enroll($data);

            $this->enrollGiftsOfEntity($enrolled);

            DB::commit();
            return $enrolled;
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }
    }

    public function setPayAmount(int $payAmount): self
    {
        if ($payAmount < 0) {
            throw EnrollmentApplicationException::payAmountCanNotBeUnderZero();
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
            throw EnrollmentApplicationException::invalidCartId();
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

    public function setPayload(string $key, mixed $value): self
    {
        $this->payload[$key] = $value;

        return $this;
    }

    public function getCreatedBy(): ?int
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?int $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    private function enroll(array $data): Enrollment
    {
        if (Enrollment::haveAlreadyEnrolled($data['entity'], $this->user)) {
            throw EnrollmentApplicationException::alreadyEnrolled();
        }

        if (! ($this->entity instanceof ProductItem) && $this->getPayAmount() > $this->entity->price) {
            throw EnrollmentApplicationException::payAmountCanNotBeMoreThanProduct($this->payAmount, $this->entity->price);
        }

        $enrollment = Enrollment::query()->create($data);

        event(new EnrollmentRegistered(
            $enrollment,
            $this->user,
            request()->ip()
        ));

        return $enrollment;
    }

    private function enrollGiftsOfEntity(Enrollment $mainEnrollment): bool
    {
        if (empty($this->entity->gift_products)) {
            return false;
        }

        $giftProductIds = $this->entity->gift_products['products'] ?? [];
        $giftNotEnrolled = Product::query()
            ->whereIn('id', $giftProductIds)
            ->doesntHave('log')
            ->get();

        foreach ($giftNotEnrolled as $gitProduct) {
            $data = $this->prepareDataForGiftEnrollment($mainEnrollment, $gitProduct, EnrollmentType::Product);
            $this->enroll($data);
        }

//        $productItems = $this->entity->gift_products['product_items'] ?? [];
//        $notEnrolledChapters = array_unique(Enrollment::query()
//            ->where('user_id', $this->user->id)
//            ->where('entity_type', 'lms_product_items')
//            ->whereIn('entity_id', $productItems)
//            ->pluck('id')
//            ->toArray() + $productItems);

//        foreach ($notEnrolledChapters as $itemId) {
//            $productItem = ProductItem::find($itemId);
//            $data = $this->prepareDataForGiftEnrollment($mainEnrollment, $productItem, EnrollmentType::Chapter);
//            $this->enroll($data);
//        }

        return true;
    }

    private function prepareDataForEnrollment(): array
    {
        return [
            'type' => $this->enrollmentType,
            'pay_amount' => $this->getPayAmount(),
            'user_id' => $this->user->id,
            'brand_id'=> $this->getDefaultBrandId(),
            'created_by' => $this->getCreatedBy(),
            'entity_type' => $this->entity->getMorphClass(),
            'entity_id' => $this->entity->id,
            'access_percent' => 100,
            'cart_id' => $this->getCartId(),
            'is_active' => true,
            'hash' => EnrollmentHashGenerator::generate(),
            'description' => $this->getDescription(),
            'support_expiration_date' => Carbon::now()->addYear(),
            'created_at' => $this->getPaidAt() ?? Carbon::now(),
            'entity' => $this->entity,
            'payload' => $this->getPayload()
        ];
    }

    private function prepareDataForGiftEnrollment(
        Enrollment $sourceEnrollment,
        HlmsCourse|Product|ProductItem $entity,
        EnrollmentType $enrollmentType
    ): array {
        $data = $this->prepareDataForEnrollment();
        $data['entity'] = $entity;
        $data['pay_amount'] = 0;
        $data['entity_type'] = $entity->getMorphClass();
        $data['entity_id'] = $entity->id;
        $data['type'] = $enrollmentType;
        $data['payload'] = [
            'gift_because_of' => $sourceEnrollment->id,
            'gift_source' => $this->entity->getMorphClass(),
        ];

        return $data;
    }


    private function getDefaultBrandId():?int
    {
        return $this->brandRepository->where('is_main', true)->first()?->id;
    }

    private function getPayload(): array
    {
        return $this->payload;
    }
}
