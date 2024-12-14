<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Client\Series;

use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Tests\APITestBase;

class ShowSeriesTest extends APITestBase
{
    public function testCanShowSeriesById(): void
    {
        // Arrange
        $series = Series::factory()->create([
            'status' => SeriesStatus::inProgress,
            'type' => SeriesType::General,
        ]);
        $this->actingAsGuess();

        // Act
        $response = $this->getJson($this->getRoute($series->id));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonStructure([
            'result' => [
                'id',
                'slug',
                'title_fa',
                'title_en',
                'type',
                'status',
                'description',
            ]
        ]);

        $result = $response->json('result');
        
        $this->assertEquals($series->id, $result['id']);
        $this->assertEquals($series->slug, $result['slug']);
    }

    public function testCanShowSeriesBySlug(): void
    {
        // Arrange
        $series = Series::factory()->create([
            'slug' => 'test-series',
            'title_fa' => 'سری تست',
            'title_en' => 'Test Series',
            'type' => SeriesType::General,
            'status' => SeriesStatus::inProgress,
        ]);
        $this->actingAsGuess();

        // Act
        $response = $this->getJson($this->getRoute('test-series', 'slug'));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        
        $this->assertEquals($series->id, $result['id']);
        $this->assertEquals('سری تست', $result['title_fa']);
        $this->assertEquals('Test Series', $result['title_en']);
    }

    public function testReturns404ForNonExistentSeries(): void
    {
        // Arrange
        $this->actingAsGuess();
        
        // Act
        $response = $this->getJson($this->getRoute(99999));

        // Assert
        $response->assertNotFound();
    }

    private function getRoute(int|string $id, ?string $field = null): string
    {
        return route('cms.api.client.v3.series.show', [
            'id' => $id,
            'field' => $field,
        ]);
    }
}
