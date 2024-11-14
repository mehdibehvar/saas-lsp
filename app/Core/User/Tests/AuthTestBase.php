<?php

namespace App\Core\User\Tests;

use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Faker\Factory;
use Tests\APITestBase;

class AuthTestBase extends APITestBase
{
    public static function mobileList(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'en_simple' => [
                'inputType' => 'mobile',
                'input' => '09987654321',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'en_without_zero' => [
                'inputType' => 'mobile',
                'input' => '9392344545',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'en_start_with_+98' => [
                'inputType' => 'mobile',
                'input' => '+989392341212',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile', 'email', 'username']
            ],
            'en_start_with_+980' => [
                'inputType' => 'mobile',
                'input' => '+9809392343232',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'en_start_with_+098' => [
                'inputType' => 'mobile',
                'input' => '+0989392343232',
                'password' => $fakerFa->password(8),
                'loginFields' => ['email', 'mobile']
            ],
            'fa_simple' => [
                'inputType' => 'mobile',
                'input' => '۰۹۹۸۷۶۵۴۳۲۱',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'fa_without_zero' => [
                'inputType' => 'mobile',
                'input' => '۹۳۹۳۴۵۱۲۱۲',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'fa_start_with_+98' => [
                'inputType' => 'mobile',
                'input' => '+۹۸۹۳۹۲۳۴۱۲۱۲',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'fa_start_with_+980' => [
                'inputType' => 'mobile',
                'input' => '+۹۸۰۹۳۹۲۳۴۱۳۴۳',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'fa_start_with_+098' => [
                'inputType' => 'mobile',
                'input' => '+۰۹۸۹۳۹۲۳۴۱۳۴۳',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'mix_simple' => [
                'inputType' => 'mobile',
                'input' => '09۹۸۷۶۵4321',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'mix_without_zero' => [
                'inputType' => 'mobile',
                'input' => '93۹۶۵4321۲',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'mix_start_with_+98' => [
                'inputType' => 'mobile',
                'input' => '+۹۸۹۳87412233',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'mix_start_with_+980' => [
                'inputType' => 'mobile',
                'input' => '+9۸۰۹۳87412233',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
            'mix_start_with_+098' => [
                'inputType' => 'mobile',
                'input' => '+0۹۸۹۳87412233',
                'password' => $fakerFa->password(8),
                'loginFields' => ['mobile']
            ],
        ];
    }

    public static function emailList(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'email' => [
                'inputType' => 'email',
                'input' => 'test@gmail.com',
                'password' => $fakerFa->password(8),
                'loginFields' => ['email']
            ],
        ];
    }

    public static function registerData(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'using_mobile_and_password' => [
                'inputType' => 'mobile',
                'input' => $fakerFa->mobileNumber(),
                'password' => $fakerFa->password(8),
                'registerFields' => ['mobile', 'password'],
            ],
            'using_email_and_password' => [
                'inputType' => 'email',
                'input' => $fakerFa->email(),
                'password' => $fakerFa->password(8),
                'registerFields' => ['email', 'password'],
            ],
            'using_username_and_password' => [
                'inputType' => 'username',
                'input' => $fakerFa->userName(),
                'password' => $fakerFa->password(8),
                'registerFields' => ['username', 'password'],
            ],
        ];
    }

    public static function authWithOTPData(): array
    {
        $registerData = self::registerData();
        unset($registerData['using_username_and_password']);

        return array_merge(self::mobileList(), self::emailList(), $registerData);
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
            ->first();

        if (! $user) {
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
        $user = $this->arrangeUser3($inputType, $input, $password);
        if (null !== $user) {
            return $user;
        }

        return User::factory()
            ->verified()
            ->create(
                [
                    $inputType => $input,
                    'password' => $password,
                ]
            );
    }

}
