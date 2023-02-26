<?php

namespace App\Core\Term\Enums;

enum TermType: string
{
    case Category = 'category';
    case Tag = 'tag';

    public function toPersian(): string
    {
        return match ($this) {
            TermType::Category => 'دسته‌بندی',
            TermType::Tag => 'برچسب',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (TermType::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
