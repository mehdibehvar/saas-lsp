<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Series;

use App\Modules\CMS\Entities\Series;
use Tests\APITestBase;

class StoreSeriesTest extends APITestBase
{
    public function testAdminCanSuccessfullyCreateSeries(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = [
            'title_fa' => 'سری تست فارسی',
            'title_en' => 'Test Series EN',
            'slug' => 'test-series',
            'type' => 'general',
            'status' => 'draft',
            'description' => 'Test Description'
        ];

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('cms_series', [
            'title_fa' => $data['title_fa'],
            'title_en' => $data['title_en'],
            'slug' => $data['slug'],
            'created_by' => $this->user->id
        ]);
    }

    public function testUnauthorizedUserCannotCreateSeries(): void
    {
        // Arrange
        $data = [
            'title_fa' => 'سری تست فارسی',
            'title_en' => 'Test Series EN',
            'slug' => 'test-series',
            'type' => 'general',
            'status' => 'draft'
        ];

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $response->assertForbidden();
    }

    public function testSeriesCreationFailsWithDuplicateSlug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->create(['slug' => 'test-series']);
        $data = [
            'title_fa' => 'سری تست فارسی',
            'title_en' => 'Test Series EN',
            'slug' => 'test-series',
            'type' => 'general',
            'status' => 'draft'
        ];

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'slug'
                ]
            ]
        ]);
    }

    public function testSeriesCreationRequiresAllMandatoryFields(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->postJson($this->getRoute(), []);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                ['field' => 'slug'],
                ['field' => 'title_fa'],
                ['field' => 'title_en'],
                ['field' => 'type'],
                ['field' => 'status']
            ]
        ]);
    }

    private function getRoute(): string
    {
        return route('cms.api.admin.v3.series.store');
    }
}
