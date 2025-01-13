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

namespace App\Core\User\Tests\Feature\Auth\API\Client\V3;

use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Services\OTPService\Generators\FakeGenerator;
use App\Core\User\Tests\AuthTestBase;
use Illuminate\Support\Facades\Mail;

/**
 * @internal
 *
 * @coversNothing
 */
final class SendTokenAPITest extends AuthTestBase
{
    /**
     * @dataProvider mobileList
     */
    public function SendTokenToTheMobile(
        string $inputType,
        string $input,
        string $password,
        array $loginFields,
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        Mail::fake();
        setting()->set([
            'user_login_fields' => json_encode($loginFields),
        ]);
        config()->set('services.sms.provider', 'fake_sms');

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), [
                'unique_key' => $input,
            ])
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame(
            trans('user::success-messages.channel_messages.sms'),
            $response->json('message')
        );
    }

    /**
     * @dataProvider emailList
     */
    public function testSendTokenToTheEmail(
        string $inputType,
        string $input,
        string $password,
        array $loginFields,
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        Mail::fake();
        setting()->set([
            'user_login_fields' => json_encode($loginFields),
        ]);
        config()->set('services.sms.provider', 'fake_sms');

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), [
                'unique_key' => $input,
            ])
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame(
            trans('user::success-messages.channel_messages.email'),
            $response->json('message')
        );
    }

    private function getRoute(): string
    {
        return route('v3.auth.send-token');
    }
}
