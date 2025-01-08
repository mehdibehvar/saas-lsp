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
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Generators\FakeGenerator;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Tests\AuthTestBase;
use Faker\Factory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

/**
 * @internal
 *
 * @coversNothing
 */
final class LoginPostAPITest extends AuthTestBase
{
    public const USER_PASSWORD = '123456qwert';

    /**
     * @dataProvider mobileList
     * @dataProvider emailList
     * @dataProvider usernameList
     * @dataProvider nationalCodeList
     */
    public function testLoginWithPassword(
        string $inputType,
        string $input,
        string $password,
        array $registerFields
    ): void {
        // Arrange
        setting()->set([
            'user_login_fields' => json_encode($registerFields),
        ]);
        $fakerFa  = Factory::create('fa_IR');
        $password = $fakerFa->password(8);
        $user     = $this->arrangeOrRegisterUser($inputType, $input, $password);
        $data     = [
            'unique_key' => $input,
            'password'   => $password,
            'auth_type'  => 'password',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data)
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        self::assertSame(
            Auth::id(),
            $user->id
        );
    }

    /**
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function testLoginWithOtp(
        string $inputType,
        string $input,
        string $password,
        array $registerFields
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        Mail::fake();
        config()->set('services.sms.provider', 'fake_sms');
        setting()->set([
            'user_login_fields' => json_encode($registerFields),
        ]);
        $user = $this->arrangeOrRegisterUser($inputType, $input);
        resolve(OTPService::class)->send(UniqueKey::normalize($input));
        $data = [
            'unique_key' => $input,
            'password'   => FakeGenerator::TEST_CODE,
            'auth_type'  => 'otp',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data)
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        self::assertSame(
            Auth::id(),
            $user->id
        );
    }

    private function getRoute(): string
    {
        return route('v3.auth.login');
    }
}
