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

namespace App\Core\Notify\DTOs;

use App\Core\Notify\Enums\TimingType;
use Carbon\Carbon;

class NotificationTiming
{
    private ?Carbon $sendAt;

    public function __construct(
        private readonly TimingType $type,
        private readonly NotificationBundle $bundle
    ) {
        $this->sendAt = now();
    }

    public static function resolved(
        string|TimingType $timingType,
        ?Carbon $sendAt = null,
        int $size = 100,
        int $delay = 0,
    ): self {
        if (is_string($timingType)) {
            $timingType = TimingType::from($timingType);
        }
        $timing = new self($timingType, new NotificationBundle($size, $delay));
        if ($timingType->isSpecialDate() && null !== $sendAt) {
            $timing->setSendAt($sendAt);
        }

        return $timing;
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
        return $this->sendAt;
    }

    public function getBundle(): NotificationBundle
    {
        return $this->bundle;
    }
}
