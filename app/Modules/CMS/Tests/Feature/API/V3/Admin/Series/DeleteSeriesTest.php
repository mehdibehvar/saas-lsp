<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Series;

use App\Modules\CMS\Entities\Series;
use Tests\APITestBase;

class DeleteSeriesTest extends APITestBase
{
    private Series $series;

    protected function setUp(): void
    {
        parent::setUp();
        $this->series = Series::factory()->create();
    }

    public function testAdminCanSuccessfullyDeleteSeries(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->deleteJson($this->getRoute($this->series->id));

        // Assert
        $response->assertOk()
            ->assertJson([
                'status' => true,
                'result' => []
            ]);
            
        $this->assertSoftDeleted('cms_series', [
            'id' => $this->series->id
        ]);
    }

    public function testUnauthorizedUserCannotDeleteSeries(): void
    {
        // Act
        $response = $this->deleteJson($this->getRoute($this->series->id));

        // Assert
        $response->assertForbidden();
    }

    public function testNonExistentSeriesCannotBeDeleted(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $nonExistentId = 99999;

        // Act
        $response = $this->deleteJson($this->getRoute($nonExistentId));

        // Assert
        $response->assertNotFound();
    }

    public function testAlreadyDeletedSeriesCannotBeDeletedAgain(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $this->series->delete();

        // Act
        $response = $this->deleteJson($this->getRoute($this->series->id));

        // Assert
        $response->assertNotFound();
    }

    private function getRoute(int $id): string
    {
        return route('cms.api.admin.v3.series.delete', ['id' => $id]);
    }
}
