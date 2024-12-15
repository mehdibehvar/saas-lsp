<?php

namespace App\Modules\CMS\Tests\Feature\Web;

use App\Modules\CMS\Entities\Hook;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class HookWebTest extends WebTestBase
{
    use WithFaker;

    public function testHookListShowsExpectedContent(): void
    {
        // Arrange
        $hook = Hook::factory()->create();

        // Act
        $response = $this->actingAsAdmin()->get(route('cms.hook.list'));

        // Assert
        $response->assertOk();
        $response->assertSee($hook->name);
        $response->assertViewHas('hooks');
    }

    public function testAddHookPageAccessible(): void
    {
        // Act
        $response = $this->actingAsAdmin()->get(route('cms.hook.add'));

        // Assert
        $response->assertOk();
    }

}
