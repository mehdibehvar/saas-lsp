<?php

namespace App\Core\User\Tests\Feature\Web;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class ManualRegisterUserWebTest extends WebTestBase
{
    use WithFaker;

    public function test_manual_register_successfully(): void
    {
        // Arrange
        config()->set('services.sms.provider', 'fake_sms');
        $password = $this->faker->password(8);
        $userPosition = Position::factory()->create();
        $userData = [
            'real_name' => $this->faker->name,
            'mobile' => $this->faker('fa_IR')->unique()->mobileNumber(),
            'email' => $this->faker->unique()->safeEmail(),
        ];

        // Act
        $response = $this->actingAsAdmin()
            ->post(
                $this->getRoute(),
                array_merge(
                    $userData,
                    [
                        'password' => $password,
                        'position_id' => $userPosition->id,
                        'other_positions' => [],
                        'mobile_verified' => 'on',
                        'email_verified' => 'on',
                        'send_login_info' => 'on',
                        'got_acceptance_to_create_user' => 'on',
                    ]
                )
            );

        $response->assertOk();
        $this->assertDatabaseHas((new User())->getTable(), $userData);
        $user = User::whereMobile($userData['mobile'])->first();
        self::assertTrue($user->mobile_verified);
        self::assertTrue($user->email_verified);
    }

    public function getRoute(): string
    {
        return route('core.user.create');
    }
}
