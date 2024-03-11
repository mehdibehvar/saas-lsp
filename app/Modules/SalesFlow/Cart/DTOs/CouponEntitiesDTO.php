<?php

namespace App\Modules\SalesFlow\Cart\DTOs;

use App\Modules\SalesFlow\Cart\Entities\ValueObjects\CouponEntities;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CouponEntitiesDTO
{
    private array $applicableUsers;
    private array $applicableEntities;
    private int $couponId;

    public static function fromRequest(Request $request, int $couponId): self
    {
        $self = new self();

        $self->applicableEntities = CouponEntities::fromArray($request->get('applicable_entities', []))->entities();
        $self->applicableUsers = $request->get('applicable_users', []);
        $self->couponId = $couponId;

        return $self;
    }

    public function getApplicableEntities(): array
    {
        $dataAsArray = [];
        foreach ($this->applicableEntities as $key => $entity) {
            $dataAsArray[$key] = [
                'id' => (int)$entity['id'],
                'coupon_id' => $this->getCouponId(),
                'entity_type' => $entity['entity_type'],
                'entity_id' => (int)$entity['entity_id'],
            ];
        }

        return $dataAsArray;
    }

    public function getApplicableUsers(): ?array
    {
        $applicableUsers = [];
        foreach ($this->applicableUsers as $key => $userId) {
            $applicableUsers[$key] = [
                'coupon_id' => $this->getCouponId(),
                'entity_id' => (int)$userId,
                'entity_type' => 'users',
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
