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

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\CouponEntities;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CouponEntitiesDTO
{
    public function __construct(
        private readonly int   $couponId,
        private readonly array $applicableUsers,
        private readonly array $applicableEntities,
    ) {
    }

    public static function fromRequest(Request $request, int $couponId): self
    {
        $entities = $request->get('applicable_entities', []);

        return new self(
            $couponId,
            $request->get('applicable_users', []),
            CouponEntities::fromArray($entities)->entities(),
        );
    }

    public function getApplicableEntities(): array
    {
        $dataAsArray = [];
        foreach ($this->applicableEntities as $key => $entity) {
            $dataAsArray[$key] = [
                'id'          => (int) $entity['id'],
                'coupon_id'   => $this->getCouponId(),
                'entity_type' => $entity['entity_type'],
                'entity_id'   => (int) $entity['entity_id'],
            ];
        }

        return $dataAsArray;
    }

    public function getApplicableUsers(): ?array
    {
        $applicableUsers = [];
        foreach ($this->applicableUsers as $key => $userId) {
            $applicableUsers[$key] = [
                'id'          => (int) $userId,
                'coupon_id'   => $this->getCouponId(),
                'entity_id'   => (int) $userId,
                'entity_type' => (new User())->getMorphClass(),
            ];
        }

        return $applicableUsers;
    }

    public function allAsArray(): array
    {
        return array_merge(
            $this->getApplicableEntities(),
            $this->getApplicableUsers(),
        );
    }

    public function allAsCollection(): Collection
    {
        return collect($this->allAsArray());
    }

    public function getCouponId(): int
    {
        return $this->couponId;
    }
}
