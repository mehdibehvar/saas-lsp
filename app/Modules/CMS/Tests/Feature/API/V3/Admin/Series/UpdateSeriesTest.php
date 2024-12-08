<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Series;

use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Tests\APITestBase;

class UpdateSeriesTest extends APITestBase
{
    private Series $series;

    protected function setUp(): void
    {
        parent::setUp();
        $this->series = Series::factory()->create();
    }

    public function testAdminCanSuccessfullyUpdateSeries(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = [
            'title_fa' => 'سری به‌روز شده',
            'title_en' => 'Updated Series EN',
            'slug' => 'updated-series',
            'type' => SeriesType::General->value,
            'status' => SeriesStatus::Completed->value,
            'description' => 'Updated Description'
        ];

        // Act
        $response = $this->putJson($this->getRoute($this->series->id), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('cms_series', [
            'id' => $this->series->id,
            'title_fa' => $data['title_fa'],
            'title_en' => $data['title_en'],
            'slug' => $data['slug'],
            'status' => $data['status']
        ]);
    }

    public function testUnauthorizedUserCannotUpdateSeries(): void
    {
        // Arrange
        $data = [
            'title_fa' => 'سری به‌روز شده',
            'title_en' => 'Updated Series EN',
            'slug' => 'updated-series',
            'type' => SeriesType::General->value,
            'status' => SeriesStatus::Draft->value
        ];

        // Act
        $response = $this->putJson($this->getRoute($this->series->id), $data);

        // Assert
        $response->assertForbidden();
    }

    public function testSeriesUpdateFailsWithDuplicateSlug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->create(['slug' => 'existing-slug']);
        $data = [
            'title_fa' => 'سری به‌روز شده',
            'title_en' => 'Updated Series EN',
            'slug' => 'existing-slug',
            'type' => SeriesType::General->value,
            'status' => SeriesStatus::Draft->value
        ];

        // Act
        $response = $this->putJson($this->getRoute($this->series->id), $data);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                ['field' => 'slug']
            ]
        ]);
    }
    

    public function testNonExistentSeriesCannotBeUpdated(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $nonExistentId = 99999;
        $data = [
            'title_fa' => 'سری به‌روز شده',
            'title_en' => 'Updated Series EN',
            'slug' => 'updated-series',
            'type' => SeriesType::General->value,
            'status' => SeriesStatus::Draft->value
        ];

        // Act
        $response = $this->putJson($this->getRoute($nonExistentId), $data);

        // Assert
        $response->assertNotFound();
    }

    private function getRoute(int $id): string
    {
        return route('cms.api.admin.v3.series.update', ['id' => $id]);
    }
}
