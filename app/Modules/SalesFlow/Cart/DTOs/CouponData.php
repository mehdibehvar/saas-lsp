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
    public int $limitPerUser = 0;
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
    )
    {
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
        $this->mustHaveEntities = CouponEntities::normalized($mustHaveEntities);

        return $this;
    }

    public function setApplicableEntities(?array $applicableEntities): self
    {
        $this->applicableEntities = CouponEntities::normalized($applicableEntities);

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
}
