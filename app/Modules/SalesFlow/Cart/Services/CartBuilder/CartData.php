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

namespace App\Modules\SalesFlow\Cart\Services\CartBuilder;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class CartData
{
    private int $quantity = 1;

    private ?Model $variant = null;

    private ?array $additive = null;

    private ?string $couponLabel = null;

    private bool $hidden = false;

    public function __construct(
        private readonly Model $entity,
        private readonly User $user,
        private readonly string $userIp,
    ) {
    }

    public function isHidden(): bool
    {
        return $this->hidden;
    }

    public function setHidden(bool $hidden): self
    {
        $this->hidden = $hidden;

        return $this;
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

    public function applyCartPolicy(): AccessResponse
    {
        $policy = $this->isHidden() ? 'addHidden' : 'add';

        return Gate::inspect($policy, [Cart::class, $this->getEntity()]);
    }
}
