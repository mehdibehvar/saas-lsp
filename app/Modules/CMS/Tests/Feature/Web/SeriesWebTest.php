<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\Web;

use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class SeriesWebTest extends WebTestBase
{
    use WithFaker;

    public function testSeriesListShowsExpectedContent(): void
    {
        // Arrange
        $series = $this->seriesProvider();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute());

        // Assert
        $response->assertOk();
        $response->assertSee($series->title_fa);
        $response->assertSee($series->title_en);
        $response->assertViewHas('series');
        $response->assertViewHas('types');
        $response->assertViewHas('statuses');
    }

    public function testSeriesStoreCreatesNewSeries(): void
    {
        // Arrange
        $data = [
            'slug' => $this->faker->slug(),
            'title_fa' => $this->faker->sentence(),
            'title_en' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'status' => SeriesStatus::Draft->value,
            'type' => SeriesType::General->value,
        ];

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getCreateRoute(), $data);

        // Assert
        $response->assertJson(['message' => 'سری جدید با موفقیت ذخیره شد']);
        $this->assertDatabaseHas('cms_series', [
            'slug' => $data['slug'],
            'title_fa' => $data['title_fa'],
            'title_en' => $data['title_en'],
        ]);
    }

    public function testSeriesUpdateModifiesExistingSeries(): void
    {
        // Arrange
        $series = $this->seriesProvider();
        $data = [
            'slug' => $this->faker->slug(),
            'title_fa' => $this->faker->sentence(),
            'title_en' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'status' => SeriesStatus::Completed->value,
            'type' => SeriesType::General->value,
        ];

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getUpdateRoute($series), $data);

        // Assert
        $response->assertJson(['message' => 'سری با موفقیت بروزرسانی شد']);
        $this->assertDatabaseHas('cms_series', [
            'id' => $series->id,
            'slug' => $data['slug'],
            'title_fa' => $data['title_fa'],
            'title_en' => $data['title_en'],
        ]);
    }

    public function testSeriesDeleteRemovesSeries(): void
    {
        // Arrange
        $series = $this->seriesProvider();

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getDeleteRoute($series));

        // Assert
        $response->assertJson(['message' => 'سری با موفقیت حذف شد']);
        $this->assertSoftDeleted($series);
    }

    private function seriesProvider(): Series
    {
        return Series::Factory()
            ->create();
    }

    private function getRoute(): string
    {
        return route('cms.series.list');
    }

    private function getCreateRoute(): string
    {
        return route('cms.series.create');
    }

    private function getUpdateRoute(Series $series): string
    {
        return route('cms.series.update', ['series' => $series]);
    }

    private function getDeleteRoute(Series $series): string
    {
        return route('cms.series.delete', ['series' => $series]);
    }
}
