<?php

namespace App\Modules\SalesFlow\Cart\DTOs;

use App\Modules\SalesFlow\Cart\Entities\ValueObjects\CouponEntities;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Carbon\Carbon;

class CouponData
{
    public bool $isGrouped = false;
    public bool $applySeparatelyToAll = false;
    public int $minCartPrice = 0;
    public int $limitPerUser = 1;
    public CouponEntities $applicableEntities;
    public CouponEntities $mustHaveEntities;
    public array $applicableUsers = [];
    public ?Carbon $expiresAt = null;
    public ?int $ownerId = null;
    public ?string $ownerType = null;

    public function __construct(
        public int        $creatorId,
        public string     $label,
        public CouponType $type,
        public int        $value,
        public int        $capacity,
        public int        $availableCount,
    ) {
        $this->label = strtolower($label);
        $this->applicableEntities = CouponEntities::empty();
        $this->mustHaveEntities = CouponEntities::empty();
    }

    public function setIsGrouped(bool $isGrouped): self
    {
        $this->isGrouped = $isGrouped;

        return $this;
    }

    public function setApplySeparatelyToAll(bool $applySeparatelyToAll): self
    {
        $this->applySeparatelyToAll = $applySeparatelyToAll;

        return $this;
    }

    public function setMinCartPrice(?int $minCartPrice): self
    {
        $this->minCartPrice = $minCartPrice ?? 0;

        return $this;
    }

    public function setLimitPerUser(?int $limitPerUser): self
    {
        $this->limitPerUser = $limitPerUser ?? 1;

        return $this;
    }

    public function setApplicableUsers(?array $applicableUsers): self
    {
        $this->applicableUsers = $applicableUsers ?? [];

        return $this;
    }

    public function setMustHaveEntities(?array $mustHaveEntities): self
    {
        $this->mustHaveEntities = CouponEntities::fromArray($mustHaveEntities);

        return $this;
    }

    public function setApplicableEntities(?array $applicableEntities): self
    {
        $this->applicableEntities = CouponEntities::fromArray($applicableEntities);

        return $this;
    }

    public function setOwnerId(?int $ownerId): self
    {
        $this->ownerId = $ownerId;

        return $this;
    }

    public function setOwnerType(?string $ownerType): self
    {
        $this->ownerType = $ownerType;

        return $this;
    }

    public function setExpiresAt(?Carbon $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'creator_id'              => $this->creatorId,
            'label'                   => $this->label,
            'type'                    => $this->type,
            'value'                   => $this->value,
            'capacity'                => $this->capacity,
            'available_count'         => $this->availableCount,
            'min_cart_price'          => $this->minCartPrice,
            'expires_at'              => $this->expiresAt,
            'must_have_entities'      => $this->mustHaveEntities,
            'apply_separately_to_all' => $this->applySeparatelyToAll,
            'limit_per_user'          => $this->limitPerUser,
            'owner_type'              => $this->ownerType,
            'owner_id'                => $this->ownerId,
        ];
    }

    public function getApplicableEntitiesAsArray(int $couponId): array
    {
        $dataAsArray = [];
        foreach ($this->applicableEntities->entities() as $key => $entity){
            $dataAsArray[$key] = [
                'coupon_id' => $couponId,
                'entity_type' => $entity['entity_type'],
                'entity_id' => $entity['entity_id'],
            ];
        }

        return $dataAsArray;
    }

    public function getApplicableUsersAsArray(int $couponId): ?array
    {
       foreach ($this->applicableUsers as $key => $userId){
           $this->applicableUsers[$key] = [
               'coupon_id' => $couponId,
               'entity_id' => $userId,
               'entity_type' => 'users',
           ];
       }

       return $this->applicableUsers;
    }
}
