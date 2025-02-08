<?php

declare(strict_types=1);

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

namespace App\Tests\Feature\Api\Client;

use App\Exceptions\StatsException;
use App\Tests\Builders\StatServiceBuilder;
use App\Tests\Traits\StatServiceTestTrait;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class StatsApiTest extends APITestBase
{
    use StatServiceTestTrait;

    public function test_api_returns_successful_response_with_valid_stats(): void
    {
        // arrange
        StatServiceBuilder::aStatService()
            ->withStats([
                'key1' => 'value1',
            ])
            ->build();

        // act
        $data = [
            'keys' => ['key1'],
        ];
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // assert
        $response
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonStructure([
                'status',
                'result' => [
                    '*' => [
                        'id',
                        'title',
                        'value',
                        'icon' => [
                            'url',
                            'mime_type',
                            'type',
                            'format',
                            'extension',
                            'size',
                            'human_readable_size',
                            'name',
                            'meta_data',
                            'medium_thumbnail',
                            'small_thumbnail',
                            'dimension',
                            'size_details',
                        ],
                    ],
                ],
            ]);
    }

    public function test_api_returns_validation_error_when_keys_missing(): void
    {
        // act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute());

        // assert
        $response->assertStatus(422);
    }

    public function test_api_returns_error_for_nonexistent_keys(): void
    {
        // arrange
        StatServiceBuilder::aStatService()
            ->build();

        // act
        $data = [
            'keys' => ['unavailable_key'],
        ];
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // assert
        $response->assertStatus(404)
            ->assertJson([
                'status' => false,
                'message' => str_replace(
                    ':keys',
                    'unavailable_key',
                    StatsException::KEYS_NOT_FOUND
                ),
                'errors' => [],
            ]);
    }

    private function getRoute($data = null): string
    {
        return route('client.v3.stats', $data);
    }
}
