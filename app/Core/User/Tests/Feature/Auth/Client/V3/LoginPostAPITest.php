<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Generators\FakeGenerator;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Tests\AuthTestBase;
use Faker\Factory;
use Illuminate\Support\Facades\Auth;
use Tests\APITestInterface;

class LoginPostAPITest extends AuthTestBase implements APITestInterface
{
    const USER_PASSWORD = '123456qwert';

    /**
     * @test
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function login_with_password(
        string $inputType,
        string $input,
        string $password,
        array  $registerFields
    ): void {
        // Arrange
        setting()->set(['user_login_fields' => json_encode($registerFields)]);
        $fakerFa = Factory::create('fa_IR');
        $password = $fakerFa->password(8);
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        $data = [
            'unique_key' => $input,
            'password' => $password,
            'auth_type' => 'password',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data);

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
        array  $registerFields
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        setting()->set(['user_login_fields' => json_encode($registerFields)]);
        $user = $this->arrangeOrRegisterUser($inputType, $input);
        resolve(OTPService::class)->send(UniqueKey::normalizeUniqueKey($input));
        $data = [
            'unique_key' => $input,
            'password' => FakeGenerator::TEST_CODE,
            'auth_type' => 'otp',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data);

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

    private function getRoute(): string
    {
        return \route('v3.auth.login');
    }
}
