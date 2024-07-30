<?php

namespace App\Core\BPMS\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Emergency = 'emergency';

    public function isMedium(): bool
    {
        return $this == self::Medium;
    }
    public function isEmergency(): bool
    {
        return $this == self::Emergency;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::Low => 'پایین',
            self::Medium => 'متوسط',
            self::High => 'زیاد',
            self::Emergency => 'اورژانسی',
        };
    }

    public function getColorClass(): string
    {
        return match ($this) {
            self::Low => 'secondary',
            self::Medium => 'primary',
            self::High => 'warning',
            self::Emergency => 'danger',
        };
    }

    public function bgColor(): string
    {
        return match ($this) {
            self::Low => 'bg-secondary-7',
            self::Medium => 'bg-primary-7',
            self::High => 'bg-warning-7',
            self::Emergency => 'bg-danger-7',
        };
    }

    public function textColor(): string
    {
        return match ($this) {
            self::Low => 'text-secondary-85',
            self::Medium => 'text-primary-85',
            self::High => 'text-warning-85',
            self::Emergency => 'text-danger-85',
        };
    }
}
