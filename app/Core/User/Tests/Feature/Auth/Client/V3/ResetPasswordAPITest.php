<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Generators\FakeGenerator;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Tests\AuthTestBase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\APITestInterface;

class ResetPasswordAPITest extends AuthTestBase implements APITestInterface
{
    use WithFaker;
    /**
     * @test
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function resetPassword(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        setting()->set(['user_login_fields' => json_encode($loginFields)]);
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        resolve(OTPService::class)->send(UniqueKey::normalizeUniqueKey($input));
        $newPassword = $this->faker->password(8);
        $data = [
            'unique_key' => $input,
            'password' => $newPassword,
            'repeat_password' => $newPassword,
            'code' => FakeGenerator::TEST_CODE,
        ];

        // Act
        $response = $this->actingAsGuess()
            ->putJson($this->getRoute(), $data);

        // Assert
        $result = $response->json('result');
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.password_reset'),
            $response->json('message')
        );
        $user->refresh()->makeVisible('password');
        $this->assertEquals($user->id, $result['user']['id']);
        $this->assertTrue(Hash::check($newPassword, $user->password));
    }

    private function getRoute(): string
    {
        return route('v3.auth.resetPassword');
    }
}
