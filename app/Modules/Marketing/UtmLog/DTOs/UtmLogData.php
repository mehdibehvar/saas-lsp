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

namespace App\Modules\Marketing\UtmLog\DTOs;

use Illuminate\Database\Eloquent\Model;

class UtmLogData
{
    public ?int $userId = null;

    public ?string $source = null;

    public ?string $medium = null;

    public ?string $device = null;

    public array $userAgentInfo = [];

    public ?string $ip = null;

    public function __construct(
        public Model $entity,
        public string $campaign,
    ) {
    }

    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function setSource(?string $source): self
    {
        $this->source = $source;

        return $this;
    }

    public function setMedium(?string $medium): self
    {
        $this->medium = $medium;

        return $this;
    }

    public function setDevice(?string $device): self
    {
        $this->device = $device;

        return $this;
    }

    public function setIp(?string $ip): self
    {
        $this->ip = $ip;

        return $this;
    }

    public function setUserAgentInfo(?array $userAgentInfo): self
    {
        $this->userAgentInfo = $userAgentInfo ?? [];

        return $this;
    }
}
