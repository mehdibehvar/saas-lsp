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

namespace App\Core\User\Tests;

use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;
use Faker\Factory;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestBase;

abstract class AuthTestBase extends APITestBase
{
    use WithFaker;

    public static function mobileList(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'en_simple' => [
                'inputType'   => 'mobile',
                'input'       => $fakerFa->mobileNumber(),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'en_without_zero' => [
                'inputType'   => 'mobile',
                'input'       => ltrim($fakerFa->mobileNumber(), '0'),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'en_start_with_+98' => [
                'inputType'   => 'mobile',
                'input'       => '+98' . ltrim($fakerFa->mobileNumber(), '0'),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'en_start_with_+980' => [
                'inputType'   => 'mobile',
                'input'       => '+980' . ltrim($fakerFa->mobileNumber(), '0'),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'en_start_with_+098' => [
                'inputType'   => 'mobile',
                'input'       => '+098' . ltrim($fakerFa->mobileNumber(), '0'),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'fa_simple' => [
                'inputType'   => 'mobile',
                'input'       => number_to_fa($fakerFa->mobileNumber()),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'fa_without_zero' => [
                'inputType'   => 'mobile',
                'input'       => number_to_fa(ltrim($fakerFa->mobileNumber(), '0')),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'fa_start_with_+98' => [
                'inputType'   => 'mobile',
                'input'       => '+۹۸' . number_to_fa(ltrim($fakerFa->mobileNumber(), '0')),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'fa_start_with_+980' => [
                'inputType'   => 'mobile',
                'input'       => '+۹۸۰' . number_to_fa(ltrim($fakerFa->mobileNumber(), '0')),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'fa_start_with_+098' => [
                'inputType'   => 'mobile',
                'input'       => '+۰۹۸' . number_to_fa(ltrim($fakerFa->mobileNumber(), '0')),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
            'mix_simple' => [
                'inputType'   => 'mobile',
                'input'       => '0939' . number_to_fa(substr($fakerFa->mobileNumber(), 4)),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['mobile'],
            ],
        ];
    }

    public static function emailList(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'email' => [
                'inputType'   => 'email',
                'input'       => 'alikhosravi175@gmail.com',
                'password'    => $fakerFa->password(8),
                'loginFields' => ['email'],
            ],
        ];
    }

    public static function usernameList(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'username' => [
                'inputType'   => 'username',
                'input'       => $fakerFa->userName,
                'password'    => $fakerFa->password(8),
                'loginFields' => ['username'],
            ],
        ];
    }

    public static function nationalCodeList(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'national_code' => [
                'inputType'   => 'national_code',
                'input'       => $fakerFa->nationalCode(),
                'password'    => $fakerFa->password(8),
                'loginFields' => ['national_code'],
            ],
        ];
    }

    protected function arrangeUser(
        string $inputType,
        string $input,
        ?string $password = null
    ): ?User {
        $input = 'mobile' === $inputType
            ? StringUtility::transformMobile($input)
            : $input;
        $user = User::query()
            ->where($inputType, '=', $input)
            ->first()
        ;

        if (!$user) {
            return null;
        }

        if (null !== $password) {
            $user->password = $password;
            $user->save();
        }

        return $user;
    }

    protected function arrangeOrRegisterUser(
        string $inputType,
        string $input,
        ?string $password = null
    ): User {
        $user = $this->arrangeUser($inputType, $input, $password);
        if (null !== $user) {
            return $user;
        }

        return User::factory()
            ->verified()
            ->state(
                [
                    $inputType => UniqueKey::normalizeUniqueKey($input)->value,
                    'password' => $password,
                ]
            )
            ->create()
        ;
    }
}
