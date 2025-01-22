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

namespace App\Tests\Feature\Api\Admin;

use App\Core\Access\Enums\PermissionType;
use App\Core\User\Entities\User;

use App\Exceptions\AdminAccessDeniedException;
use App\Http\Middleware\AdminAccessMiddleware;
use App\Tests\Builders\RouteBuilder;
use Illuminate\Support\Facades\Event;
use Tests\APITestBase;

class AdminAccessTest extends APITestBase
{
    private array $routeInfo;

    protected function setUp(): void
    {
        parent::setUp();
        Event::fake();
        $this->routeInfo = $this->getSampleAdminRoute();
    }

    public function test_normal_client_should_not_have_access_to_admin_routes()
    {
        $response = $this->actingAsClient()
            ->makeRequest();

        $this->assertDeniedAccess($response);
    }

    public function test_user_with_proper_permission_and_position_can_access_admin_route()
    {
        $user = $this->createUserWithAccess(
            [$this->getRequiredPermission()],
            'employee'
        );
        $response = $this->actingAs($user)
            ->makeRequest();

        $this->assertSuccessfulAccess($response);
    }

    public function test_user_with_permission_but_wrong_position_cannot_access_admin_route()
    {
        $user = $this->createUserWithAccess(
            [$this->getRequiredPermission()],
            'pr_manager'
        );

        $response = $this->actingAs($user)
            ->makeRequest();

        $this->assertDeniedAccess($response);
    }

    public function test_user_with_position_but_no_permission_cannot_access_admin_route()
    {
        $user = $this->createUserWithAccess();

        $response = $this->actingAs($user)
            ->makeRequest();

        $this->assertDeniedAccess($response);
    }

    private function createUserWithAccess(?array $permissions = null, ?string $position = null): User
    {
        return User::factory()
            ->when($permissions !== null, function($factory) use ($permissions) {
                return $factory->withPermissions($permissions);
            })
            ->when($position !== null, function($factory) use ($position) {
                return $factory->withPosition($position);
            })
            ->create();
    }

    private function assertSuccessfulAccess($response): void
    {
        $this->assertNotEquals(
            403,
            $response->status(),
            'Failed asserting that user has admin access'
        );
    }

    private function assertDeniedAccess($response): void
    {
        $response->assertForbidden();
        $response->assertJsonFragment([
            'message' => AdminAccessDeniedException::MESSAGE
        ]);

        $this->assertInstanceOf(
            AdminAccessDeniedException::class,
            $response->exception
        );
    }

    private function getRequiredPermission(): string
    {
        $permissionType = $this->getPermissionTypeFromMethod($this->routeInfo['method']);
        return "{$this->routeInfo['module']}:{$permissionType->value}";
    }

    private function getSampleAdminRoute(): array
    {
        return RouteBuilder::aRoute()
            ->withSide("admin")
            ->withVersion("v3")
            ->withMiddleware(AdminAccessMiddleware::class)
            ->build();
    }

    private function makeRequest()
    {
        $methodName = strtolower($this->routeInfo['method']) . 'Json';
        return $this->$methodName($this->routeInfo['uri']);
    }

    private function getPermissionTypeFromMethod(string $method): PermissionType
    {
        return config('admin_access_control')[strtoupper($method)];
    }
}
