<?php

namespace App\Core\BPMS\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Emergency = 'emergency';

    public function toPersian()
    {
        return match ($this) {
          self::Low => 'پایین',
          self::Medium => 'متوسط',
          self::High => 'زیاد',
          self::Emergency => 'اورژانسی',
        };
    }

    public function bgColor()
    {
        return match ($this) {
          self::Low => 'bg-secondary',
          self::Medium => 'bg-primary-20',
          self::High => 'bg-warning',
          self::Emergency => 'bg-danger',
        };
    }
    public function textColor()
    {
        return match ($this) {
          self::Low => 'text-secondary',
          self::Medium => 'text-primary',
          self::High => 'text-warning',
          self::Emergency => 'text-danger',
        };
    }
}
