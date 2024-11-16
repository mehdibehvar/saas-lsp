<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Generators\FakeGenerator;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Tests\AuthTestBase;
use Illuminate\Support\Facades\Auth;
use Tests\APITestInterface;

class LoginGetAPITest extends AuthTestBase implements APITestInterface
{
    /**
     * @test
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function login_with_password(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void
    {
        // Arrange
        setting()->set(['user_login_fields' => json_encode($loginFields)]);
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        $data = [
            'unique_key' => $input,
            'password' => $password,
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
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function login_with_otp(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void
    {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        setting()->set(['user_login_fields' => json_encode($loginFields)]);
        $user = $this->arrangeOrRegisterUser($inputType, $input);
        resolve(OTPService::class)->send(UniqueKey::normalizeUniqueKey($input));
        $data = [
            'unique_key' => $input,
            'password' => FakeGenerator::TEST_CODE,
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
}
