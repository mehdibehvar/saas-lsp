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
        $this->prepareStatService([
            'ServiceOne' => [
                'key1' => 'value1',
                'key2' => 'value2',
            ],
        ]);

        // act
        $data = ['keys' => ['key1', 'key2']];
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // assert
        $response
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJson([
                'status' => true,
                'result' => [
                    'key1' => [
                        'id'    => "c2add694bf942dc77b376592d9c862cd",
                        'title' => 'key1',
                        'value' => 'value1',
                    ],
                    'key2' => [
                        'id'    => "78f825aaa0103319aaa1a30bf4fe3ada",
                        'title' => 'key2',
                        'value' => 'value2',
                    ],
                ],
            ])
            ->assertJsonStructure([
                'result' => [
                    '*' => [
                        'icon' => self::$iconStructureKeys
                    ]
                ]
            ])
        ;
    }

    public function test_api_returns_validation_error_when_keys_missing(): void
    {
        // act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute());

        // assert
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
        // arrange
        $this->prepareStatService([
            'ServiceOne' => [
                'key_stats' => 'value1',
            ],
        ]);

        // act
        $data = ['keys' => ['unavailable_key']];

        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($data));

        // assert
        $response->assertStatus(404)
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

    private function getRoute($data = null): string
    {
        return route('client.v3.stats',$data);
    }
}
