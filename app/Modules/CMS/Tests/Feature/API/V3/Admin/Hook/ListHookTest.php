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
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class ListHookTest extends APITestBase
{
    public function testAdminCanListHooks(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Hook::factory()->count(3)->create();

        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);
    }

    public function testUnauthorizedUserCannotListHooks(): void
    {
        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $response->assertForbidden();
    }

    public function testHookListCanBeFilteredBySearch(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Hook::factory()->create([
            'title_en' => 'Specific Hook',
        ]);
        Hook::factory()->create([
            'title_en' => 'Another Hook',
        ]);

        // Act
        $response = $this->getJson($this->getRoute() . '?search=title_en:Specific&searchFields=title_en');

        // Assert
        $this->assertSuccessAPIResponse($response);

        self::assertSame('Specific Hook', $response->json('result.0.title_en'));
    }

    protected function getRoute(): string
    {
        return route('cms.api.admin.v3.hook.index');
    }
}
