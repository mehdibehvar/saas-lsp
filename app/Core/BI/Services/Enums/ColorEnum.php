<?php

namespace App\Core\BI\Services\Enums;

use Illuminate\Support\Arr;

enum ColorEnum: string
{
    case Primary = 'primary';
    case Secondary = 'secondary-85';
    case Success = 'success';
    case Danger = 'danger';
    case Warning = 'warning';
    case Purple = 'purple';
    case Orange = 'orange';
    case Pink = 'pink';
    case Peach = 'peach';
    case Mint = 'mint';
    case Navy = 'navy';
    case Teal = 'teal';
    case Brown = 'brown';
    case Sage = 'sage';
    case Green = 'green';
    case Yellow = 'yellow';
    case Red = 'red';
    case Blue = 'blue';
    case Gray = 'gray';
    case Primary60 = 'primary-60';
    case Secondary60 = 'secondary-60';
    case Success60 = 'success-60';
    case Danger60 = 'danger-60';
    case Warning60 = 'warning-60';

    public function toCssName(): string
    {
        return $this->value;
    }

    public function toVarName(): string
    {
        return "var(--$this->value)";
    }

    public static function list(): array
    {
        return Arr::map(self::cases(), fn (self $case) => $case->toVarName());
    }

    public static function convert(string $colorName)
    {
        $key = str($colorName)->studly()->value();
        if (! empty(array_filter(self::cases(), fn ($enum) => $enum->name === $key))) {
            return constant("self::$key");
        }

        return self::convert(str($colorName)->before('-')->value());
    }
}