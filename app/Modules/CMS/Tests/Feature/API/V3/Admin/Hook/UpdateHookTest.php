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

use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Enums\HookStatus;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class UpdateHookTest extends APITestBase
{
    private Hook $hook;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hook = Hook::factory()->create();
    }

    public function testAdminCanSuccessfullyUpdateHook(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = [
            'title_en'    => 'Updated Hook',
            'description' => 'Updated Hook Description',
            'status'      => HookStatus::Published->value,
        ];

        // Act
        $response = $this->putJson($this->getRoute($this->hook), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('cms_hooks', [
            'id'          => $this->hook->id,
            'title_en'    => $data['title_en'],
            'description' => $data['description'],
            'status'      => $data['status'],
        ]);
    }

    public function testUnauthorizedUserCannotUpdateHook(): void
    {
        // Arrange
        $data = [
            'title'  => 'Updated Hook',
            'status' => HookStatus::Draft->value,
        ];

        // Act
        $response = $this->putJson($this->getRoute($this->hook), $data);

        // Assert
        $response->assertForbidden();
    }

    public function testHookUpdateFailsWithInvalidStatus(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = [
            'title'  => 'Updated Hook',
            'status' => 'invalid_status',
        ];

        // Act
        $response = $this->putJson($this->getRoute($this->hook), $data);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'status',
                ],
            ],
        ]);
    }

    protected function getRoute(Hook $hook): string
    {
        return route('cms.api.admin.v3.hook.update', [
            'id' => $hook->id,
        ]);
    }
}
