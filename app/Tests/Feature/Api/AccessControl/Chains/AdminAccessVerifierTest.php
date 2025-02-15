<?php

namespace App\Tests\Feature\Api\AccessControl\Chains;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use App\Tests\Feature\Api\AccessControl\BaseAccessVerifierTest;
use Illuminate\Foundation\Testing\WithFaker;

class AdminAccessVerifierTest extends BaseAccessVerifierTest
{
    use WithFaker;

    public function test_user_without_required_permissions_is_denied_access_to_admin_routes()
    {
        // arrange
        $route = $this->collectAdminGetRoute();
        $position = Position::factory()
            ->create();

        $user = User::factory()
            ->withPermissions([$this->faker->word.":".$this->faker->word])
            ->withPosition($position->name_en)
            ->create();

        // act
        $response = $this->actingAsAdmin($user)
            ->getJson($route->uri());

        // assert
        $response
            ->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => sprintf(
                    'شما دسترسی لازم برای مشاهده ماژول %s را ندارید',
                    $this->extractModuleFromUri($route->uri())
                ),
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

    public function test_client_api_routes_skip_admin_access_check()
    {
        // arrange
        $route = $this->collectClientGetRoute();
        $position = Position::factory()->create();

        $user = User::factory()
            ->withPermissions([$this->faker->word.":".$this->faker->word])
            ->withPosition($position->name_en)
            ->create();

        // act
        $response = $this->actingAsAdmin($user)
            ->getJson($route->uri());

        // assert
        $response->assertOk();
    }

    private function extractModuleFromUri(string $uri): string
    {
        $uri = trim($uri, '/');
        $uriParts = explode('/', $uri);

        return $uriParts[3] ?? 'unknown';
    }
}
