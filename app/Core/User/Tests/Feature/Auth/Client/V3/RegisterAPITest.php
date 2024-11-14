<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Entities\User;
use App\Core\User\Tests\AuthTestBase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\APITestInterface;

class RegisterAPITest extends AuthTestBase implements APITestInterface
{
    /**
     * @test
     * @dataProvider registerData
     */
    public function register(
        string $inputType,
        string $input,
        string $password,
        array  $registerFields
    ): void {
        // Arrange
        setting()->set(['required_registration_fields' => json_encode($registerFields)]);

        // Act
        $response = $this->postJson(
            $this->getRoute(),
            [
                $inputType => $input,
                'password' => $password,
                'password_confirmation' => $password,
            ]
        );

        // assert
        $result = $response->json('result');
        $response->assertStatus(200);
        $this->assertEquals($result['user']['id'], Auth::id());
        $registerUser = User::query()->find(Auth::id())->makeVisible(['password']);
        $this->assertEquals($input, $registerUser->$inputType);
        $this->assertTrue(Hash::check($password, $registerUser->password));
        $this->assertEquals(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        $this->assertTrue($result['is_registered']);
    }

    private function getRoute(): string
    {
        return route('v3.auth.register');
    }
}
