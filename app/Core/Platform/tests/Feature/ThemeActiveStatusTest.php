<?php

namespace App\Core\Platform\tests\Feature;

use App\Core\Platform\Entities\Theme;
use Faker\Factory;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ThemeActiveStatusTest extends TestCase
{
    use DatabaseTransactions;

    public function setUp(): void
    {
        parent::setUp();
        DB::table('core_themes')->where('is_active', true)->update(['is_active' => false]);
        $this->assertCount(0, Theme::where('is_active', true)->get());
    }

    /** @test */
    public function it_allows_only_one_active_theme(): void
    {
        // Arrange
        $theme1 = Theme::factory()->create(['is_active' => false]);
        $theme2 = Theme::factory()->create(['is_active' => false]);

        // Act
        $theme1->update(['is_active' => true]);

        // Assert
        $this->assertTrue($theme1->fresh()->is_active);
        $this->assertFalse($theme2->fresh()->is_active);

        // Act
        $theme2->update(['is_active' => true]);

        // Assert
        $this->assertFalse($theme1->fresh()->is_active);
        $this->assertTrue($theme2->fresh()->is_active);
        $this->assertCount(1, Theme::where('is_active', true)->get());
    }


    /** @test */
    public function it_disables_active_theme_when_deleted()
    {
        // Arrange
        $theme = Theme::factory()->create(['is_active' => true]);

        // Act
        $theme->delete();

        // Assert
        $this->assertFalse($theme->fresh()->is_active);
        $this->assertDatabaseHas('core_themes', ['id' => $theme->id, 'is_active' => false]);
    }

    /** @test */
    public function it_prevents_multiple_active_themes_due_to_trigger(): void
    {
        // Arrange
        $this->insertTheme(['is_active' => true]);

        // Act
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('Only one theme can be active at a time!');

        $this->insertTheme(['is_active' => true]);

        // Assert
        $this->assertCount(1, Theme::where('is_active', true)->get());
    }

    private function insertTheme(array $attributes = []): void
    {
        $faker = Factory::create();

        $defaults = [
            'name_en' => $faker->word,
            'name_fa' => $faker->word,
            'is_active' => true,
            'variables' => json_encode([]),
            'created_by' => 1,
            'version' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $data = array_merge($defaults, $attributes);

        DB::table('core_themes')->insert($data);
    }
}
