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

    public function toClass()
    {
        return match ($this) {
          self::Low => 'secondary',
          self::Medium => 'primary',
          self::High => 'warning',
          self::Emergency => 'danger',
        };
    }
}
