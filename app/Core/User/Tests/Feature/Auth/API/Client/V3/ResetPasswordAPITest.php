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
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * @internal
 *
 * @coversNothing
 */
final class ResetPasswordAPITest extends AuthTestBase
{
    use WithFaker;

    /**
     * @dataProvider mobileList
     * @dataProvider emailList
     */
    public function testResetPassword(
        string $inputType,
        string $input,
        string $password,
        array $loginFields
    ): void {
        // Arrange
        $this->app->bind(OTPGenerator::class, FakeGenerator::class);
        Mail::fake();
        config()->set('services.sms.provider', 'fake_sms');
        setting()->set([
            'user_login_fields' => json_encode($loginFields),
        ]);
        $user = $this->arrangeOrRegisterUser($inputType, $input, $password);
        resolve(OTPService::class)->send(UniqueKey::normalize($input));
        $newPassword = $this->faker->password(8);
        $data        = [
            'unique_key'      => $input,
            'password'        => $newPassword,
            'repeat_password' => $newPassword,
            'code'            => FakeGenerator::TEST_CODE,
        ];

        // Act
        $response = $this->actingAsGuess()
            ->putJson($this->getRoute(), $data)
        ;

        // Assert
        $result = $response->json('result');
        $this->assertSuccessAPIResponse($response);
        self::assertSame(
            trans('user::success-messages.password_reset'),
            $response->json('message')
        );
        $user->refresh()->makeVisible('password');
        self::assertSame($user->id, $result['user']['id']);
        self::assertTrue(Hash::check($newPassword, $user->password));
    }

    private function getRoute(): string
    {
        return route('v3.auth.resetPassword');
    }
}
