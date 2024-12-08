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
     * @dataProvider mobileList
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
        setting()->set(
            [
                'required_registration_fields' => json_encode($registerFields),
            ]
        );

        // Act
        $response = $this->actingAsGuess()
            ->postJson(
                $this->getRoute(),
                [
                    $inputType              => $input,
                    'password'              => $password,
                    'password_confirmation' => $password,
                ]
            )
        ;

        // Asserts
        $data = $response->json('data');
        $response->assertOk();
        self::assertTrue(Auth::check());
        $registerUser = User::query()->find(Auth::id())->makeVisible(['password']);
        self::assertTrue(Hash::check($password, $registerUser->password));
        self::assertSame(
            trans('user::success-messages.registered'),
            $response->json('message')
        );
        self::assertNotEmpty($data['token']);
    }

    private function getRoute(): string
    {
        return route('api.auth.register');
    }
}
