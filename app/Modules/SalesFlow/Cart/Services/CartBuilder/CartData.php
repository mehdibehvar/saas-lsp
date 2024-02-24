<?php

namespace App\Modules\SalesFlow\Cart\Services\CartBuilder;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class CartData
{
    private int $quantity = 1;
    private ?Model $variant = null;
    private ?array $additive = null;
    private ?string $couponLabel = null;

    public function __construct(
        private readonly Model $entity,
        private readonly User $user,
        private readonly string $userIp,
    ) {
    }

    public function setCouponLabel(?string $couponLabel): self
    {
        $this->couponLabel = $couponLabel;
        return $this;
    }

    public function setVariant(?Model $variant): self
    {
        $this->variant = $variant;
        return $this;
    }

    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }

    public function setAdditive(?array $additive): self
    {
        $this->additive = $additive;
        return $this;
    }

    public function getEntity(): Model
    {
        return $this->entity;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getUserIp(): string
    {
        return $this->userIp;
    }

    public function getVariant(): ?Model
    {
        return $this->variant;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getAdditive(): ?array
    {
        return $this->additive;
    }

    public function getCouponLabel(): ?string
    {
        return $this->couponLabel;
    }

}
