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
final class LoginAPITest extends AuthTestBase
{
    /**
     * @dataProvider mobileList
     * @dataProvider emailList
     * @dataProvider usernameList
     * @dataProvider nationalCodeList
     */
    public function testLoginUsingPassword(
        string $inputType,
        string $input,
        string $password,
        array $loginFields
    ): void {
        // Arrange
        setting()->set(
            [
                'user_login_fields' => json_encode($loginFields),
            ]
        );
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        $data = [
            'auth_method' => 'password',
            'input'       => $input,
            'password'    => $password,
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data)
        ;

        $response->assertOk();
        self::assertSame(
            trans('user::success-messages.logged_in'),
            $response->json('message')
        );
        self::assertNull($response->json('backUrl'));
        self::assertNotEmpty($response->json('data.token'));
        self::assertSame($user->id, Auth::id());
    }

    /**
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function testLoginUsingOTP(
        string $inputType,
        string $input,
        string $password,
        array $loginFields
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        Mail::fake();
        setting()->set(
            [
                'user_login_fields' => json_encode($loginFields),
            ]
        );
        config()->set('services.sms.provider', 'fake_sms');
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        resolve(OTPService::class)->send(UniqueKey::normalize($input));
        $data = [
            'auth_method' => 'otp',
            'input'       => $input,
            'otp'         => FakeGenerator::TEST_CODE,
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), $data)
        ;

        $response->assertOk();
        self::assertSame(
            trans('user::success-messages.logged_in'),
            $response->json('message')
        );
        self::assertNull($response->json('backUrl'));
        self::assertNotEmpty($response->json('data.token'));
        self::assertSame($user->id, Auth::id());
    }

    private function getRoute(): string
    {
        return route('api.auth.login');
    }
}
