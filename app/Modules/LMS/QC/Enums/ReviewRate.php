<?php

namespace App\Modules\LMS\QC\Enums;

use Illuminate\Support\Facades\Vite;

enum ReviewRate: int
{
    case VeryBad = 1;
    case Bad = 2;
    case Goodish = 3;
    case Good = 4;
    case Excellent = 5;

    public function toPersian(): string
    {
        return match ($this) {
            self::VeryBad => 'خیلی بد',
            self::Bad => 'بد',
            self::Goodish => 'نسبتا خوب',
            self::Good => 'خوب',
            self::Excellent => 'عالی',
        };
    }

    public function toIcon(): string
    {
        return match ($this) {
            self::VeryBad => 'si-emotion-neutral text-danger-70',
            self::Bad => 'si-emotion-sad text-warning-70',
            self::Goodish => 'si-emotion-neutral text-secondary-70',
            self::Good => 'si-emotion-smile text-primary-70',
            self::Excellent => 'si-emotion-happy text-success-70',
        };
    }

    public function toEmoji(): string
    {
        $emoji = match ($this) {
            self::VeryBad => 'angry',
            self::Bad => 'bad',
            self::Goodish => 'meh',
            self::Good => 'smile',
            self::Excellent => 'hearts',
        };

        return Vite::asset("resources/assets/img/defaults/face/{$emoji}.svg");
    }

    public function toColor(): string
    {
        return match ($this) {
            self::VeryBad => '#c12511',
            self::Bad => '#c18b11',
            self::Goodish => '#3d3f3d',
            self::Good => '#117ec1',
            self::Excellent => '#04ad0a',
        };
    }

    public function toFaIcon(): string
    {
        return match ($this) {
            self::VeryBad => 'fa-face-angry',
            self::Bad => 'fa-face-frown',
            self::Goodish => 'fa-face-meh',
            self::Good => 'fa-face-smile',
            self::Excellent => 'fa-face-grin-hearts',
        };
    }
}
