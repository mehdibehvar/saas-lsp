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

use App\Core\User\Tests\AuthTestBase;
use Illuminate\Support\Facades\Auth;

/**
 * @internal
 *
 * @coversNothing
 */
final class PreLoginAPITest extends AuthTestBase
{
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
        array $loginFields
    ): void {
        // Arrange
        setting()->set(
            [
                'user_login_fields' => json_encode($loginFields),
            ]
        );
        $this->arrangeOrRegisterUser($inputType, $input, $password);

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute(), compact('input'))
        ;

        $response->assertOk();
        self::assertSame('', $response->json('message'));
        self::assertFalse(Auth::check());
    }

    private function getRoute(): string
    {
        return route('api.auth.pre.login');
    }
}
