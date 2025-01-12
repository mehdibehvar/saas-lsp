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
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentException;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentService
{
    private int $payAmount = 0;

    private bool $forceFree = false;

    private ?Carbon $paidAt = null;

    private ?int $cartId = null;

    private ?string $description = null;

    private array $payload = [];

    private ?int $createdBy = null;

    private bool $isGift = false;

    private bool $withoutDispatchedEvent = false;

    private BrandRepository $brandRepository;

    public function __construct(
        private HlmsCourse|Product|ProductItem $entity,
        private User                           $user,
        private EnrollmentType                 $enrollmentType,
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

    /**
     * @throws EnrollmentException
     */
    private function enroll(array $data): Enrollment
    {
        if (Enrollment::haveAlreadyEnrolled($data['entity'], $this->user)) {
            throw EnrollmentException::alreadyEnrolled($this->user->full_name, $this->entity->title_short);
        }

        if (! ($this->entity instanceof ProductItem) && $this->getPayAmount() > $this->entity->price) {
            throw EnrollmentException::payAmountCanNotBeMoreThanProduct(
                $this->entity->title_short,
                $this->entity->price,
            );
        }

        $enrollment = Enrollment::query()
            ->create($data)
        ;

        if (!$this->withoutDispatchedEvent) {
            event(
                new EnrollmentRegistered(
                    $enrollment,
                    $this->user,
                    request()->ip(),
                    $this->isGift,
                )
            );
        }

        return $enrollment;
    }

    /**
     * @throws EnrollmentException
     */
    private function enrollGiftsOfEntity(Enrollment $mainEnrollment): void
    {
        if (empty($this->entity->gift_products)) {
            return;
        }

        $giftProductIds = $this->entity->gift_products['products'] ?? [];
        $giftNotEnrolled = Product::query()
            ->whereIn('id', $giftProductIds)
            ->doesntHave('log')
            ->get();

        foreach ($giftNotEnrolled as $gitProduct) {
            try {
                $data = $this->prepareDataForGiftEnrollment(
                    $mainEnrollment,
                    $gitProduct,
                    EnrollmentType::Product
                );
                $this
                    ->setGift()
                    ->enroll($data);
            } catch (\Exception $exception) {
                Log::error($exception->getMessage(), compact('exception'));

                continue;
            }
        }
    }

    private function prepareDataForEnrollment(): array
    {
        return [
            'type' => $this->enrollmentType,
            'pay_amount' => $this->getPayAmount(),
            'user_id' => $this->user->id,
            'brand_id' => $this->getDefaultBrandId(),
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
            'payload' => $this->getPayload(),
        ];
    }

    private function prepareDataForGiftEnrollment(
        Enrollment                     $sourceEnrollment,
        HlmsCourse|Product|ProductItem $entity,
        EnrollmentType                 $enrollmentType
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

    public function withoutDispatchedEvent(): self
    {
        $this->withoutDispatchedEvent = true;

        return $this;
    }

    public function setPayAmount(int $payAmount): self
    {
        if ($payAmount < 0) {
            throw EnrollmentException::payAmountCanNotBeUnderZero();
        }

        $this->payAmount = $payAmount;

        return $this;
    }

    public function setForceFree(bool $forceFree): self
    {
        $this->forceFree = $forceFree;

        return $this;
    }

    public function setPaidAt(Carbon $paidAt): self
    {
        $this->paidAt = $paidAt;

        return $this;
    }

    public function setCartId(int $cartId): self
    {
        if ($cartId <= 0) {
            throw EnrollmentException::invalidCartId();
        }

        $this->cartId = $cartId;

        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function setPayload(string $key, mixed $value): self
    {
        $this->payload[$key] = $value;

        return $this;
    }

    public function setCreatedBy(?int $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function setGift(): self
    {
        $this->isGift = true;

        return $this;
    }

    public function getPayAmount(): int
    {
        return $this->payAmount;
    }

    public function getForceFree(): bool
    {
        return $this->forceFree;
    }

    public function getPaidAt(): ?Carbon
    {
        return $this->paidAt;
    }

    public function getCartId(): ?int
    {
        return $this->cartId;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCreatedBy(): ?int
    {
        return $this->createdBy;
    }

    private function getDefaultBrandId(): ?int
    {
        return $this->brandRepository->where('is_main', true)->first()?->id;
    }

    private function getPayload(): array
    {
        return $this->payload;
    }
}
