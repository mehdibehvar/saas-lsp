<?php

declare(strict_types = 1);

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

namespace App\Modules\SalesFlow\Cart\DTOs;

use App\Modules\SalesFlow\Cart\Entities\ValueObjects\MustHaveEntities;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class CouponData implements Arrayable
{
    public bool $isGrouped = false;

    public bool $applySeparatelyToAll = false;

    public int $minCartPrice = 0;

    public int $limitPerUser = 1;

    public MustHaveEntities $mustHaveEntities;

    public ?Carbon $expiresAt = null;

    public ?int $ownerId = null;

    public ?string $ownerType = null;

    public function __construct(
        public int $creatorId,
        public string $label,
        public CouponType $type,
        public int $value,
        public int $capacity,
        public int $availableCount,
    ) {
        $this->label            = strtolower($label);
        $this->mustHaveEntities = MustHaveEntities::empty();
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

    public function setMustHaveEntities(?array $mustHaveEntities): self
    {
        $this->mustHaveEntities = MustHaveEntities::fromArray($mustHaveEntities);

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
}
