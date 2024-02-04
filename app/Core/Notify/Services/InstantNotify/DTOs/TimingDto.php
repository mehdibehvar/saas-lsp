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

namespace App\Core\Notify\Services\InstantNotify\DTOs;

use App\Core\Notify\Services\InstantNotify\TimingType;
use Carbon\Carbon;

class TimingDto
{
    private ?Carbon $sendAt = null;

    public function __construct(
        private readonly TimingType $type,
        private readonly BundleDto $bundle
    ) {
    }

    public function setSendAt(Carbon $sendAt): self
    {
        $this->sendAt = $sendAt;

        return $this;
    }

    public function getType(): TimingType
    {
        return $this->type;
    }

    public function getSendAt(): Carbon
    {
        return $this->sendAt ?? now();
    }

    public function getBundle(): BundleDto
    {
        return $this->bundle;
    }
}
