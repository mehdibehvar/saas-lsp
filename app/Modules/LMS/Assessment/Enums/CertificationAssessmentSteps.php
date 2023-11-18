<?php

namespace App\Modules\LMS\Assessment\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;
use App\Exceptions\LSPInvalidData;
use App\Modules\LMS\Product\Enums\ProductItemType;

enum CertificationAssessmentSteps: int
{
    use EnumHasPersianListTrait;

    case Intro = 0;
    case Quiz1 = 1;
    case Quiz2 = 2;
    case Quiz3 = 3;
    case Quiz4 = 4;
    case Kata1 = 5;
    case Interview1 = 6;
    case Certification = 7;


    public function toPersian(): string
    {
        return match ($this) {
            self::Intro => 'معرفی',
            self::Quiz1 => 'آزمون سطح ساده',
            self::Quiz2 => 'آزمون سطح متوسط',
            self::Quiz3 => 'آزمون سطح سخت',
            self::Quiz4 => 'آزمون سطح چالشی',
            self::Kata1 => 'کاتا سطح چالشی',
            self::Interview1 => 'مصاحبه',
            self::Certification => 'گواهی',
        };
    }

    public static function nextStep($value): int
    {
        $currentValue = self::tryFrom($value);
        if (isset(self::cases()[$currentValue->value + 1])) {
            return $currentValue->value + 1;
        }

        throw new LSPInvalidData('گام بعدی وجود ندارد.');
    }

    public static function getEnglishNameOfStep(int $step): string
    {
        $key = self::tryFrom($step)->value;

        return strtolower(substr($key, 0, strpos($key, '_')));
    }

    public static function casesWithName(): array
    {
        $items = [];
        $cases = self::cases();

        foreach ($cases as $case) {
            $items[] = [
                'id' => $case->value,
                'label' => $case->name,
                'persian_label' => $case->toPersian(),
            ];
        }

        return $items;
    }

    public static function allExceptCertification(): array
    {
        $cases = self::casesWithName();

        unset($cases[array_key_last($cases)]);

        return $cases;
    }

    public static function englishNameWithPersianValue(): array
    {
        $items = [];
        foreach (self::cases() as $case) {
            $items[$case->name] = $case->toPersian();
        }

        return $items;
    }

    public static function toProductItem(int $case): int
    {
        return match ($case) {
            self::Intro->value => ProductItemType::Intro->value,
            self::Quiz1->value, self::Quiz2->value, self::Quiz3->value, self::Quiz4->value => ProductItemType::Quiz->value,
            self::Kata1->value => ProductItemType::Kata->value,
            self::Interview1->value => ProductItemType::Interview->value,
        };
    }
}
