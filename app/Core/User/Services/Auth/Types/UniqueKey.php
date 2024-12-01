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

namespace App\Core\User\Services\Auth\Types;

use App\Core\General\Utilities\StringUtility;
use App\Core\User\Enums\UniqueKeyTypes;

class UniqueKey implements \Stringable
{
    private function __construct(
        public readonly string $value,
        public readonly UniqueKeyTypes $type,
    ) {
    }

    public static function normalize(string $uniqueKey): self
    {
        $uniqueKey = number_to_en(trim($uniqueKey));
        if (is_valid_email($uniqueKey)) {
            return new self($uniqueKey, UniqueKeyTypes::Email);
        }

        if (self::isNationalCodeAllowed() && is_valid_national_code($uniqueKey)) {
            return new self($uniqueKey, UniqueKeyTypes::NationalCode);
        }

        $mobile = StringUtility::transformMobile($uniqueKey);
        if (is_valid_mobile($mobile)) {
            return new self($mobile, UniqueKeyTypes::Mobile);
        }

        return new self($uniqueKey, UniqueKeyTypes::Username);
    }

    private static function isNationalCodeAllowed(): bool
    {
        return in_array(
            'national_code',
            array_unique(
                array_merge(
                    get_user_login_fields(),
                    get_registration_fields()
                )
            )
        );
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public static function empty(): self
    {
        return new self('', UniqueKeyTypes::Username);
    }
}
