<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\OTPService;
use Illuminate\Support\Facades\Auth;
use Tests\APITestBase;
use Tests\APITestInterface;

class LoginGetAPITest extends APITestBase implements APITestInterface
{
    const USER_PASSWORD = '123456qwert';

    public static function uniqueKeyList(): array
    {
        return [
            'en_simple' => ['09987654321'],
            'en_without_zero' => ['9392344545'],
            'en_start_with_+98' => ['+989392341212'],
            'en_start_with_+980' => ['+9809392343232'],
            'en_start_with_+098' => ['+0989392343232'],
            'fa_simple' => ['۰۹۹۸۷۶۵۴۳۲۱'],
            'fa_without_zero' => ['۹۳۹۳۴۵۱۲۱۲'],
            'fa_start_with_+98' => ['+۹۸۹۳۹۲۳۴۱۲۱۲'],
            'fa_start_with_+980' => ['+۹۸۰۹۳۹۲۳۴۱۳۴۳'],
            'fa_start_with_+098' => ['+۰۹۸۹۳۹۲۳۴۱۳۴۳'],
            'mix_simple' => ['09۹۸۷۶۵4321'],
            'mix_without_zero' => ['93۹۶۵4321۲'],
            'mix_start_with_+98' => ['+۹۸۹۳87412233'],
            'mix_start_with_+980' => ['+9۸۰۹۳87412233'],
            'mix_start_with_+098' => ['+0۹۸۹۳87412233'],
            'email' => ['test@gmail.com'],
        ];
    }

    /**
     * @test
     * @dataProvider uniqueKeyList
     */
    public function login_with_password(string $input): void
    {
        // Arrange
        setting(['user_login_fields' => ['mobile', 'email']]);
        $user = $this->arrangeUser(UniqueKey::normalizeUniqueKey($input));
        $data = [
            'unique_key' => $input,
            'password' => self::USER_PASSWORD,
            'auth_type' => 'password',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // Assert
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        $this->assertEquals(
            Auth::id(),
            $user->id
        );
    }

    /**
     * @test
     * @dataProvider uniqueKeyList
     */
    public function login_with_otp(string $input): void
    {
        // Arrange
        setting(['user_login_fields' => ['mobile', 'email']]);
        $uniqueKey = UniqueKey::normalizeUniqueKey($input);
        $user = $this->arrangeUser($uniqueKey);
        resolve(OTPService::class)->send($uniqueKey);
        $data = [
            'unique_key' => $input,
            'password' => OTPService::TEST_CODE,
            'auth_type' => 'otp',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // Assert
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        $this->assertEquals(
            Auth::id(),
            $user->id
        );
    }

    private function getRoute(array $data): string
    {
        return \route('v3.auth.login-get').'?'.\http_build_query($data);
    }

    private function arrangeUser(UniqueKey $uniqueKey): User
    {
        $user = User::query()
            ->where($uniqueKey->type->value, '=', $uniqueKey->value)
            ->first();

        if ($user) {
            $user->password = self::USER_PASSWORD;
            $user->save();

            return $user;
        }

        return User::factory()
            ->verified()
            ->create(
                [
                    $uniqueKey->type->value => $uniqueKey->value,
                    'password' => self::USER_PASSWORD,
                ]
            );
    }
}
