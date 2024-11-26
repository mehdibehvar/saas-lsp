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

use App\Core\User\Tests\AuthTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class LogoutAPITest extends AuthTestBase
{
    public function testLogout(): void
    {
        // Arrange
        $this->actingAsClient();

        // Act
        $response = $this->getJson($this->getRoute());

        // assert
        $response->assertOk();
        self::assertEmpty($response->json('result'));
        self::assertSame(
            trans('user::success-messages.logout'),
            $response->json('message')
        );
        $this->accessToken->refresh();
        self::assertNotNull($this->accessToken->logout_at);
    }

    private function getRoute(): string
    {
        return route('v3.auth.logout');
    }
}
