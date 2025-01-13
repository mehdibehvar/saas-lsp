<?php

declare(strict_types=1);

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

namespace App\Core\User\Tests\Feature\Auth\API\V1;

use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Generators\FakeGenerator;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Tests\AuthTestBase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

/**
 * @internal
 *
 * @coversNothing
 */
final class LoginOrRegisterAPITest extends AuthTestBase
{
    /**
     * @dataProvider mobileList
     * @dataProvider usernameList
     * @dataProvider emailList
     * @dataProvider usernameList
     * @dataProvider nationalCodeList
     */
    public function testLoginWithPassword(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void {
        // Arrange
        setting()->set(
            [
                'user_login_fields' => json_encode($loginFields),
            ]
        );
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        $data = [
            'input' => $input,
            'password' => $password,
            'auth_method' => 'password',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data);

        // Assert
        $result = $response->json('data');
        $response->assertOK();
        self::assertSame(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        self::assertFalse($result['is_user_registered']);
        self::assertNotNull($result['token']);
        self::assertSame($user->id, Auth::id());
    }

    /**
     * @dataProvider mobileList
     * @dataProvider usernameList
     * @dataProvider emailList
     * @dataProvider usernameList
     * @dataProvider nationalCodeList
     */
    public function testRegisterWithPassword(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void {
        // Arrange
        setting()->set(
            [
                'user_login_fields' => json_encode($loginFields),
            ]
        );
        $data = [
            'input' => $input,
            'password' => $password,
            'auth_method' => 'password',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data);

        // Assert
        $result = $response->json('data');
        $response->assertOK();
        self::assertSame(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        self::assertTrue(Auth::check());
        self::assertNotNull(Auth::id());
        self::assertTrue($result['is_user_registered']);
        self::assertNotNull($result['token']);
    }

    /**
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function testLoginWithOtp(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        Mail::fake();
        config()->set('services.sms.provider', 'fake_sms');
        setting()->set(
            [
                'user_login_fields' => json_encode($loginFields),
            ]
        );
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        resolve(OTPService::class)->send(UniqueKey::normalize($input));
        $data = [
            'input' => $input,
            'otp' => FakeGenerator::TEST_CODE,
            'auth_method' => 'otp',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data);

        // Assert
        $result = $response->json('data');
        $response->assertOK();
        self::assertSame(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        self::assertSame($user->id, Auth::id());
        self::assertFalse($result['is_user_registered']);
        self::assertNotNull($result['token']);
    }

    /**
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function testRegisterWithOtp(
        string $inputType,
        string $input,
        string $password,
        array  $loginFields
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        Mail::fake();
        config()->set('services.sms.provider', 'fake_sms');
        setting()->set(
            [
                'user_login_fields' => json_encode($loginFields),
            ]
        );
        resolve(OTPService::class)->send(UniqueKey::normalize($input));
        $data = [
            'input' => $input,
            'otp' => FakeGenerator::TEST_CODE,
            'auth_method' => 'otp',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data);

        // Assert
        $result = $response->json('data');
        $response->assertOK();
        self::assertSame(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        self::assertTrue(Auth::check());
        self::assertNotNull(Auth::id());
        self::assertTrue($result['is_user_registered']);
        self::assertNotNull($result['token']);
    }

    private function getRoute(): string
    {
        return route('api.auth.loginOrRegister');
    }
}
