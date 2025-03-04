<?php

namespace App\Core\User\Tests\Feature\API\V3\Admin;

use App\Core\Access\Enums\PermissionType;
use App\Core\User\Database\Factories\UserFactory;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestBase;

class UserIndexApiTest extends APITestBase
{
    use WithFaker;

    public function test_api_returns_success_response_without_module_or_role_level()
    {
        //Arrange
        $this->setupUser()->create();

        //Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute());

        //Assert
        $this->assertSuccessAPIResponse($response);
    }

    public function test_api_returns_users_with_permission_type_filter()
    {
        // Arrange
        list($module, $permissionType) = $this->setUpUserWithPermissions();

        // Act
        $response = $this->actingAsAdmin()->getJson(
            $this->getRoute([
                'module' => $module,
                'permission_type' => $permissionType
            ])
        );

        // Assert
        $this->assertSuccessAPIResponse($response);

        $this->assertUsersHavePermission(
            users: $response->json('result'),
            permission: "{$module}:{$permissionType}"
        );
    }

    private function setUpUserWithPermissions(): array
    {
        $module = $this->faker->word;
        $permissionType = collect(PermissionType::cases())->random()->value;

        $user = $this->setupUser()
            ->withPermissions(["{$module}:{$permissionType}"])
            ->create();

        return [$module, $permissionType, $user];
    }

    private function setupUser(): UserFactory|Factory
    {
        return User::factory();
    }

    private function assertUsersHavePermission(array $users, string $permission): void
    {
        $this->assertTrue(
            collect($users)->every(function ($returnedUser) use ($permission) {
                return in_array($permission, $returnedUser['permissions']);
            })
        );
    }

    private function getRoute(array $data = []): string
    {
        return route('core.user.api.admin.v3.user.index', $data);
    }
}
