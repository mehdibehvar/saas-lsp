<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Tests\AuthTestBase;
use Faker\Factory;
use Illuminate\Support\Facades\Auth;
use Tests\APITestBase;
use Tests\APITestInterface;

class AuthGetAPITest extends AuthTestBase implements APITestInterface
{
    /**
     * @test
     * @dataProvider mobileList
     * @dataProvider emailList
     * @dataProvider registerData
     */
    public function auth_with_password(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void
    {
        // Arrange
        setting()->set(['user_login_fields' => json_encode($loginFields)]);
        $user = $this->arrangeUser($inputType, $input, $password);
        $data = [
            'unique_key' => $input,
            'password' => $password,
            'auth_type' => 'password',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // Assert
        $result = $response->json('result');
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        $this->assertEquals(
            Auth::id(),
            $result['user']['id']
        );
        if (null === $user) {
            $this->assertTrue($result['is_registered']);
        }
        if (null !== $user) {
            $this->assertEquals(
                $user->id,
                $result['user']['id']
            );
        }
    }

    /**
     * @test
     * @dataProvider authWithOTPData
     */
    public function auth_with_otp(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void
    {
        // Arrange
        setting()->set(['user_login_fields' => json_encode($loginFields)]);
        $user = $this->arrangeUser($inputType, $input, $password);
        resolve(OTPService::class)->send(UniqueKey::normalizeUniqueKey($input));
        $data = [
            'unique_key' => $input,
            'password' => OTPService::TEST_CODE,
            'auth_type' => 'otp',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // Assert
        $result = $response->json('result');
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        $this->assertEquals(
            Auth::id(),
            $result['user']['id']
        );
        if (null === $user) {
            $this->assertTrue($result['is_registered']);
        }
        if ($user !== null) {
            $this->assertEquals(
                $user->id,
                $result['user']['id']
            );
        }
    }

    private function getRoute(array $data): string
    {
        return \route('v3.auth.auth-get').'?'.\http_build_query($data);
    }
}
