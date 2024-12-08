<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Series;

use App\Modules\CMS\Entities\Series;
use Tests\APITestBase;

class ListSeriesTest extends APITestBase
{

    public function testAdminCanSuccessfullyRetrieveSeriesList(): self
    {
        // Arrange
        $this->actingAsAdmin();
        
        Series::factory()->count(3)->create([
            'created_by' => $this->user->id
        ]);

        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);

        return $this;
    }

    public function testSeriesListPaginationWorks(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->count(15)->create([
            'created_by' => $this->user->id
        ]);

        // Act
        $response = $this->getJson($this->getRoute() . '?page=2&per_page=10');
    
        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals(2, $response->json('meta.pagination.current_page'));
    }

    public function testUnauthorizedUserCannotAccessSeriesList(): void
    {
        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $response->assertForbidden();
    }

    public function testSeriesListCanBeFilteredByTitle(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->create([
            'title_en' => 'Target Series',
            'created_by' => $this->user->id
        ]);

        // Act
        $response = $this->getJson($this->getRoute() . '?search=Target');

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals('Target Series', $response->json('result.0.title_en'));
    }

    private function getRoute(): string
    {
        return route('cms.api.admin.v3.series.index');
    }
}
