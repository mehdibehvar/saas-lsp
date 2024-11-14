<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use Tests\APITestBase;
use Tests\APITestInterface;

class SendTokenAPITest extends APITestBase implements APITestInterface
{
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
        ];
    }

    /**
     * @test
     * @dataProvider uniqueKeyList
     */
    public function send_token(string $uniqueKey): void
    {
        // Arrange
        config()->set('services.sms.provider', 'fake_sms');

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), ['unique_key' => $uniqueKey]);

        // Assert
        $response->assertStatus(200);
        $this->assertEquals(
            trans('user::success-messages.channel_messages.sms'),
            $response->json('message')
        );
    }


    private function getRoute(): string
    {
        return route('v3.auth.send-token');
    }
}
