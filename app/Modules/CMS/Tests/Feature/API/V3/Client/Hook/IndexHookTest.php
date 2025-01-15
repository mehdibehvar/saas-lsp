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

namespace App\Modules\CMS\Tests\Feature\API\V3\Client\Hook;

use App\Modules\CMS\Entities\Hook;
use Tests\APITestBase;

/**
 * Class IndexHookTest.
 *
 * This class contains feature tests for the index hook functionality in the CMS API.
 * It verifies the ability to list hooks.
 *
 * @internal
 *
 * @coversNothing
 */
final class IndexHookTest extends APITestBase
{
    /**
     * Test that hooks can be indexed.
     *
     * This test ensures that the API responds with a success status when requesting the list of hooks.
     */
    public function testCanIndexHook(): void
    {
        // Arrange
        $hook = Hook::factory()->create();

        // Act
        $response = $this->actingAsGuess()->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);
    }

    /**
     * Get the API route for indexing hooks.
     *
     * @return string the full route URL
     */
    protected function getRoute(): string
    {
        return route('cms.api.client.v3.hook.index');
    }
}
