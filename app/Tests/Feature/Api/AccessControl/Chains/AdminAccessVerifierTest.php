<?php

namespace App\Tests\Feature\Api\AccessControl\Chains;

use App\Core\User\Entities\User;
use App\Tests\Feature\Api\AccessControl\BaseAccessVerifierTest;
use Illuminate\Foundation\Testing\WithFaker;

class AdminAccessVerifierTest extends BaseAccessVerifierTest
{
    use WithFaker;

    public function test_user_without_required_permissions_is_denied_access_to_admin_routes()
    {
        // arrange
        $route = $this->collectAdminGetRoute();
        $user = User::factory()
            ->withPermissions([$this->faker->word])
            ->create();

        // act
        $response = $this->actingAsAdmin($user)
            ->getJson($route->uri());

        // assert
        $response
            ->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'شما دسترسی ندارید!',
                'data' => []
            ]);
    }

    public function test_user_with_required_permissions_can_access_admin_routes()
    {
        // arrange
        $route = $this->collectAdminGetRoute();

        $user = User::factory()
            ->withPosition("platform_owner")
            ->create();

        // act
        $response = $this->actingAsAdmin($user)
            ->getJson($route->uri());

        //assert
        $response->assertOk();
    }
}
