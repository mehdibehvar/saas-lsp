<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Hook;

use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use Tests\APITestBase;

class DeleteHookTest extends APITestBase
{
    private Hook $hook;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hook = Hook::factory()->create();
    }

    public function testAdminCanSuccessfullyDeleteHook(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->deleteJson($this->getRoute($this->hook->id));

        // Assert
        $response->assertOk()
            ->assertJson([
                'status' => true,
                'result' => []
            ]);
        $this->assertSoftDeleted('cms_hooks', [
            'id' => $this->hook->id
        ]);
    }

    public function testUnauthorizedUserCannotDeleteHook(): void
    {
        // Act
        $response = $this->deleteJson($this->getRoute($this->hook->id));

        // Assert
        $response->assertForbidden();
    }

    public function testNonExistentHookCannotBeDeleted(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->deleteJson($this->getRoute(9999));

        // Assert
        $response->assertNotFound();
    }

    protected function getRoute(int $id): string
    {
        return route('cms.api.admin.v3.hook.delete', ['id' => $id]);
    }
}
