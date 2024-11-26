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

use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class AuthSettingAPITest extends APITestBase
{
    public function testGetAuthSettings(): void
    {
        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute())
        ;

        // Assert
        $response->assertOk();
    }

    private function getRoute(): string
    {
        return route('v3.auth.setting-get');
    }
}
