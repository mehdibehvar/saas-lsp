<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Services\OTPService\Generators\FakeGenerator;
use App\Core\User\Tests\AuthTestBase;
use Tests\APITestInterface;

class SendTokenAPITest extends AuthTestBase implements APITestInterface
{
    /**
     * @test
     * @dataProvider mobileList
     */
    public function send_token_to_the_mobile(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields,
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        setting()->set(['user_login_fields' => json_encode($loginFields)]);
        config()->set('services.sms.provider', 'fake_sms');

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), ['unique_key' => $input]);

        // Assert
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.channel_messages.sms'),
            $response->json('message')
        );
    }

    /**
     * @test
     * @dataProvider emailList
     */
    public function send_token_to_the_email(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields,
    ): void
    {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        setting()->set(['user_login_fields' => json_encode($loginFields)]);
        config()->set('services.sms.provider', 'fake_sms');

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), ['unique_key' => $input]);

        // Assert
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.channel_messages.email'),
            $response->json('message')
        );
    }


    private function getRoute(): string
    {
        return route('v3.auth.send-token');
    }
}
