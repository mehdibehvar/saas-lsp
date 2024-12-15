<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Client\Series;

use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Tests\APITestBase;

class IndexSeriesTest extends APITestBase
{

    public function testCanListSeries(): void
    {
        // Arrange
        Series::factory()->count(3)->create([
            'status' => SeriesStatus::inProgress,
            'type' => SeriesType::General,
        ]);
        $this->actingAsGuess();

        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);

        $response->assertJsonStructure([
            'result' => [
                '*' => [
                    'id',
                    'slug',
                    'title_fa',
                    'title_en',
                    'type',
                    'status',
                ]
            ]
        ]);
    }

    public function testCanPaginateSeries(): void
    {
        // Arrange
        Series::factory()->count(15)->create([
            'status' => SeriesStatus::inProgress,
        ]);
        $this->actingAsGuess();

        // Act
        $response = $this->getJson($this->getRoute() . '?per_page=5');

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonCount(5, 'result');
    }

    public function testCanFilterSeriesByType(): void
    {
        // Arrange
        Series::factory()->count(2)->create(['type' => SeriesType::General]);
        Series::factory()->count(3)->create(['type' => SeriesType::Podcast]);

        // Act
        $response = $this->getJson($this->getRoute(['search' => 'type:podcast', 'searchFields' => 'type']) . '?search=type:podcast');
        
        // Assert
        $this->assertSuccessAPIResponse($response);
        $result = collect($response->json('result'));
        unset($result['meta']);        $result->each(function ($item) {
            $this->assertEquals(
                SeriesType::Podcast->value,
                $item['type']['value'],
                'All items should have podcast type'
            );
        });
    }

    private function getRoute(array $params = []): string
    {
        return route('cms.api.client.v3.series.index', $params);
    }
}
