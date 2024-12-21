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

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Hook;

use App\Modules\CMS\Enums\HookStatus;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class StoreHookTest extends APITestBase
{
    public function testAdminCanSuccessfullyCreateHook(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = [
            'slug'        => 'test-hook',
            'title_en'    => 'Test Hook',
            'title_fa'    => 'تست هوک',
            'description' => 'Test Hook Description',
            'status'      => HookStatus::Published->value,
            'fields'      => [
                'field1' => 'value1',
            ],
            'views' => 0,
        ];

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('cms_hooks', [
            'slug'        => $data['slug'],
            'title_en'    => $data['title_en'],
            'title_fa'    => $data['title_fa'],
            'description' => $data['description'],
            'status'      => $data['status'],
        ]);
    }

    public function testUnauthorizedUserCannotCreateHook(): void
    {
        // Arrange
        $data = [
            'slug'        => 'test-hook',
            'title_en'    => 'Test Hook',
            'title_fa'    => 'تست هوک',
            'description' => 'Test Hook Description',
            'status'      => HookStatus::Draft->value,
        ];

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $response->assertForbidden();
    }

    protected function getRoute(): string
    {
        return route('cms.api.admin.v3.hook.store');
    }
}
