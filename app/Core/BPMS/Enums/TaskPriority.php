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

namespace App\Core\BPMS\Enums;

enum TaskPriority: string
{
    case Low       = 'low';
    case Medium    = 'medium';
    case High      = 'high';
    case Emergency = 'emergency';

    public static function default(): self
    {
        return self::Medium;
    }

    public function isMedium(): bool
    {
        return self::Medium === $this;
    }
    public function isEmergency(): bool
    {
        return $this == self::Emergency;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::Low       => 'پایین',
            self::Medium    => 'متوسط',
            self::High      => 'زیاد',
            self::Emergency => 'اورژانسی',
        };
    }

    public function getColorClass(): string
    {
        return match ($this) {
            self::Low       => 'secondary',
            self::Medium    => 'primary',
            self::High      => 'warning',
            self::Emergency => 'danger',
        };
    }

    public function bgColor(): string
    {
        return match ($this) {
            self::Low       => 'bg-secondary-7',
            self::Medium    => 'bg-primary-7',
            self::High      => 'bg-warning-7',
            self::Emergency => 'bg-danger-7',
        };
    }

    public function textColor(): string
    {
        return match ($this) {
            self::Low       => 'text-secondary-85',
            self::Medium    => 'text-primary-85',
            self::High      => 'text-warning-85',
            self::Emergency => 'text-danger-85',
        };
    }
}
