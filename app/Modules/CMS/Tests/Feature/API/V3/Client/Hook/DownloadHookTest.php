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
use App\Modules\CMS\Enums\HookDownloadType;
use App\Modules\CMS\Enums\HookStatus;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Tests\APITestBase;

/**
 * Class DownloadHookTest.
 *
 * This class contains feature tests for the download hook functionality in the CMS API.
 * It verifies various scenarios such as successful download, missing download link, and login requirement.
 *
 * @internal
 *
 * @coversNothing
 */
final class DownloadHookTest extends APITestBase
{
    /**
     * @var Generator
     */
    protected $faker;

    /**
     * Set up the test environment.
     * Initializes the Faker instance for generating fake data.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->faker = FakerFactory::create('fa_IR');
    }

    /**
     * Test that a client can successfully download using a valid hook.
     *
     * This test ensures that when a valid hook is provided, the API responds with a success status
     * and includes a 'short_link' in the result.
     */
    public function testDownloadLink(): void
    {
        // Arrange
        $hook = Hook::factory()->create(
            [
                'status'             => HookStatus::Published,
                'download_short_url' => $this->faker->url,
            ]
        );

        // Act
        $response = $this->actingAsClient()->postJson(
            $this->getRoute([
                'id' => $hook->id,
            ]),
            [
                'mobile'    => $this->faker->mobileNumber(),
                'full_name' => $this->faker->name,
                'email'     => $this->faker->email,
            ]
        );

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertArrayHasKey('short_link', $response->json('result'));
    }

    /**
     * Test that the API returns an error when a download link is not found.
     *
     * This test verifies that the API responds with a 422 status and an appropriate error message
     * when the download link is missing.
     */
    public function testDownloadLinkNotFound(): void
    {
        // Arrange
        $hook = Hook::factory()->create(
            [
                'status'             => HookStatus::Published,
                'download_short_url' => null,
            ]
        );

        // Act
        $response = $this->actingAsClient()->postJson(
            $this->getRoute([
                'id' => $hook->id,
            ]),
            [
                'mobile'    => $this->faker->mobileNumber(),
                'full_name' => $this->faker->name,
                'email'     => $this->faker->email,
            ]
        );

        // Assert
        $response->assertStatus(422);
    }

    /**
     * Test that login is required for downloading when specified.
     *
     * This test checks that the API returns a 403 status and an appropriate error message
     * when the 'required_login' condition is true and the user is not logged in.
     */
    public function testLoginRequired(): void
    {
        // Arrange
        $hook = Hook::factory()->create(
            [
                'status'             => HookStatus::Published,
                'download_short_url' => $this->faker->url,
                'fields'             => [
                    'conditions' => [
                        'required_login' => true,
                    ],
                ],
            ]
        );

        // Act
        $response = $this->actingAsGuess()->postJson(
            $this->getRoute([
                'id' => $hook->id,
            ]),
            [
                'mobile'    => $this->faker->mobileNumber(),
                'full_name' => $this->faker->name,
                'email'     => $this->faker->email,
            ]
        );

        // Assert
        $response->assertStatus(403);
    }

    /**
     * Get the API route for the hook download store.
     *
     * @param array $params route parameters
     *
     * @return string the full route URL
     */
    protected function getRoute(array $params = []): string
    {
        return route('cms.api.client.v3.hook-download.store', $params);
    }
}
