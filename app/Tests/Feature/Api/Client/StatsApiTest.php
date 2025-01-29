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

namespace App\Tests\Feature\Api\Client;

use App\Exceptions\StatsException;
use App\Tests\Traits\StatServiceTestTrait;
use App\ValueObjects\Stat;
use Illuminate\Testing\TestResponse;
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
        // Arrange
        $this->prepareStatService([
            'ServiceOne' => [
                'key1' => 'value1',
                'key2' => 'value2',
            ],
        ]);

        // Act
        $response = $this->makeRequest(['key1', 'key2']);

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'result' => [
                    'key1' => [
                        'id'    => md5('key1'),
                        'title' => 'key1',
                        'value' => 'value1',
                        'icon'  => Stat::DEFAULT_ICON,
                    ],
                    'key2' => [
                        'id'    => md5('key2'),
                        'title' => 'key2',
                        'value' => 'value2',
                        'icon'  => Stat::DEFAULT_ICON,
                    ],
                ],
            ])
        ;
    }

    public function test_api_returns_validation_error_when_keys_missing(): void
    {
        // Act
        $response = $this->makeRequest();

        // Assert
        $response->assertStatus(422)
            ->assertJson([
                'status'  => false,
                'message' => 'اطلاعات وارد شده نامعتبر است',
            ])
            ->assertJsonFragment([
                'field'   => 'keys',
                'message' => 'برای دریافت آمار و اطلاعات، ارسال کلیدها الزامی است.',
            ])
        ;
    }

    public function test_api_returns_error_for_nonexistent_keys(): void
    {
        // Arrange
        $this->prepareStatService([
            'ServiceOne' => [
                'key_stats' => 'value1',
            ],
        ]);

        // Act
        $response = $this->makeRequest(['unavailable_key']);

        // Assert
        $response->assertStatus(422)
            ->assertJsonStructure([
                'status',
                'message',
                'errors',
            ])
            ->assertJson([
                'status'  => false,
                'message' => str_replace(
                    ':keys',
                    'unavailable_key',
                    StatsException::KEYS_NOT_FOUND
                ),
                'errors' => [],
            ])
        ;
    }

    private function makeRequest(array $keys = []): TestResponse
    {
        return $this->json('GET', route('client.v3.stats'), [
            'keys' => $keys,
        ]);
    }
}
