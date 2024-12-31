<?php

namespace App\Core\User\Tests\Feature\Auth\API\Admin\V3;

use App\Core\Access\Enums\RoleLevel;
use Tests\APITestBase;

class UserIndexApiTest extends APITestBase
{

    public function test_api_with_valid_module_name_and_role_level()
    {
        //act
        $response = $this->actingAsAdmin()
            ->getJson(route('user.index', [
                'module' => 'core',
                'role_level' => RoleLevel::Reader->value
            ]));

        //assert
        $response->assertStatus(200);
        $this->assertSuccessAPIResponse($response);

        $users = $response->json();
        $this->assertIsArray($users, 'Expected response to be an array');

        foreach ($users['result'] as $user) {
            $this->assertTrue(
                in_array("core:read", $user['permissions']),
                "User with ID {$user['id']} does not have the expected permission."
            );
        }


    }

}
