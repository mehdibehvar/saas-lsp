<?php

namespace App\Core\Platform\tests\Feature;

use App\Core\Platform\Entities\Theme;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ThemeActiveStatusTest extends TestCase
{
    use DatabaseTransactions;
    /** @test */
    public function it_allows_only_one_active_theme(): void
    {
        // Arrange
        $activeTheme = Theme::where('is_active', true)->first();
        $activeTheme?->update(['is_active' => false]);

        $theme1 = Theme::factory()->create(['is_active' => false]);
        $theme2 = Theme::factory()->create(['is_active' => false]);

        // Act
        $theme1->update(['is_active' => true]);

        // Assert
        $this->assertTrue($theme1->fresh()->is_active);
        $this->assertFalse($theme2->fresh()->is_active);

        // Act
        $theme2->update(['is_active' => true]);

        // Assert: Only the second theme should be active
        $this->assertFalse($theme1->fresh()->is_active);
        $this->assertTrue($theme2->fresh()->is_active);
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
}
