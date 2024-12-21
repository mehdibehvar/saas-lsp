<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\Tests\Feature\Web;

use App\Modules\CMS\Entities\Hook;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class HookWebTest extends WebTestBase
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
