<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Hook;

use App\Modules\CMS\Entities\Hook;
use Tests\APITestBase;

class ListHookTest extends APITestBase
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
        Hook::factory()->create(['title_en' => 'Specific Hook']);
        Hook::factory()->create(['title_en' => 'Another Hook']);

        // Act
        $response = $this->getJson($this->getRoute() . '?search=Specific');

        // Assert
        $this->assertSuccessAPIResponse($response);

        $this->assertEquals('Specific Hook', $response->json('result.0.title_en'));

    }

    protected function getRoute(): string
    {
        return route('cms.api.admin.v3.hook.index');
    }
}
