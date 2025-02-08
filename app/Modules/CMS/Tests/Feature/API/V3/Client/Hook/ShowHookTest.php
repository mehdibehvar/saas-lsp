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
use App\Modules\CMS\Enums\HookStatus;
use Tests\APITestBase;

/**
 * Class ShowHookTest.
 *
 * This class contains feature tests for the show hook functionality in the CMS API.
 * It verifies the ability to retrieve hook details by slug.
 *
 * @internal
 *
 * @coversNothing
 */
final class ShowHookTest extends APITestBase
{
    /**
     * Test that a hook can be shown by its slug.
     *
     * This test ensures that when a valid slug is provided, the API responds with a success status
     * and the hook details are correctly retrieved.
     */
    public function testCanShowHookBySlug(): void
    {
        // Arrange
        $hook = Hook::factory()->create(
            [
                'status' => HookStatus::Published,
            ]
        );

        // Act
        $response = $this->actingAsGuess()->getJson($this->getRoute([
            'slug' => $hook->slug,
        ]));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertSame($hook->id, $result['id']);
        self::assertSame($hook->slug, $result['slug']);
    }

    /**
     * Get the API route for showing a hook by slug.
     *
     * @param array $params route parameters
     *
     * @return string the full route URL
     */
    protected function getRoute(array $params = []): string
    {
        return route('cms.api.client.v3.hook.show', $params);
    }
}
