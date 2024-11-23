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

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use App\Core\User\Entities\User;
use App\Core\User\Tests\AuthTestBase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * @internal
 *
 * @coversNothing
 */
final class RegisterAPITest extends AuthTestBase
{
    /**
     * @dataProvider emailList
     * @dataProvider usernameList
     * @dataProvider nationalCodeList
     */
    public function testRegister(
        string $inputType,
        string $input,
        string $password,
        array $registerFields
    ): void {
        // Arrange
        setting()->set([
            'required_registration_fields' => json_encode($registerFields),
        ]);

        // Act
        $response = $this->postJson(
            $this->getRoute(),
            [
                $inputType              => $input,
                'password'              => $password,
                'password_confirmation' => $password,
            ]
        );

        // assert
        $result = $response->json('result');
        $response->assertOk();
        self::assertSame($result['user']['id'], Auth::id());
        $registerUser = User::query()->find(Auth::id())->makeVisible(['password']);
        self::assertSame($input, $registerUser->{$inputType});
        self::assertTrue(Hash::check($password, $registerUser->password));
        self::assertSame(
            trans('user::success-messages.welcome_message'),
            $response->json('message')
        );
        self::assertTrue($result['is_registered']);
    }

    private function getRoute(): string
    {
        return route('v3.auth.register');
    }
}
