<?php

namespace App\Modules\SalesFlow\Receivable\Tests\Feature\API\V3;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartBuilder;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestBase;

class ProformaFormDataAPITest extends APITestBase
{
    use WithFaker;

    public static function dataProvider(): array
    {
        return [
            'without_any_tasks' => [
                'daysWithUs' => 3,
                'enrollmentsCount' => 2,
                'productsCount' => 2,
                'taskCount' => 0,
            ],
            'without_any_carts' => [
                'daysWithUs' => 7,
                'enrollmentsCount' => 1,
                'productsCount' => 0,
                'taskCount' => 2,
            ],
            'with_carts_and_tasks' => [
                'daysWithUs' => 9,
                'enrollmentsCount' => 0,
                'productsCount' => 1,
                'taskCount' => 2,
            ],
            'without_any_items' => [
                'daysWithUs' => 25,
                'enrollmentsCount' => 0,
                'productsCount' => 0,
                'taskCount' => 0,
            ],
        ];
    }

    /**
     * @dataProvider dataProvider
     * @throws \Exception
     */
    public function test_get_form_data(
        $daysWithUs,
        $enrollmentsCount,
        $productsCount,
        $tasksCount,
    ): void {
        // Arrange
        $fullName = $this->faker('fa_IR')->name;
        $mobile = $this->faker('fa_IR')->mobileNumber();
        $user = $this->provideUser($enrollmentsCount, $daysWithUs, $fullName, $mobile);
        $this->provideCart($user, $productsCount);
        $this->provideTasks($user, $tasksCount);

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute($user));

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        $this->assertEquals($enrollmentsCount, $result['enrollments_count']);
        $this->assertEquals($daysWithUs, $result['days_with_us']);
        $this->assertEquals($fullName, $result['full_name']);
        $this->assertEquals($mobile, $result['mobile']);

        $this->assertTrue(isset($result['products']));
        $this->assertEquals(($productsCount + $tasksCount), $result['total']['count']);
    }

    public function test_get_form_for_guests(): void
    {
        // Arrange
        $fullName = $this->faker('fa_IR')->name;
        $mobile = $this->faker('fa_IR')->mobileNumber();
        $taskCount = 3;
        $tasks = Task::factory()
            ->state(
                [
                    'full_name' => $fullName,
                    'mobile' => $mobile,
                ]
            )
            ->count($taskCount)
            ->create()
        ;

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute($tasks->first()));

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        $this->assertEquals($fullName, $result['full_name']);
        $this->assertEquals($mobile, $result['mobile']);

        $this->assertTrue(isset($result['products']));
        $this->assertEquals($taskCount, $result['total']['count']);
    }

    private function getRoute(User|Task $entity): string
    {
        return route(
            'salesflow.receivable.api.admin.v3.proforma.formData',
            [
                'mobile' => $entity->mobile,
            ]
        );
    }

    private function provideUser(
        int    $enrollmentsCount,
        int    $daysWithUs,
        string $fullName,
        string $mobile
    ): User {
        return User::factory()
            ->state([
                        'display_name' => $fullName,
                        'real_name' => $fullName,
                        'mobile' => $mobile,
                    ])
            ->hasEnrollments($enrollmentsCount)
            ->create(
                [
                    'created_at' => now()->subDays($daysWithUs),
                ]
            );
    }

    private function provideCart(User $user, int $productsCount): ?Cart
    {
        if (0 === $productsCount) {
            return null;
        }

        $products = Product::factory()
            ->hasItems(2)
            ->count($productsCount)
            ->create()
        ;

        $this->actingAsClient($user);
        foreach ($products as $product) {
            $cartData = (new CartData($product, $user, $this->faker->ipv4()));
            $response = resolve(CartBuilder::class, compact('cartData'))->build();
        }

        if (! isset($response)) {
            throw new \Exception('Cart builder response not found');
        }

        return $response->getCart();
    }

    private function provideTasks(?User $user, int $tasksCount): ?Collection
    {
        if (0 === $tasksCount) {
            return null;
        }

        return Task::factory()
            ->state(
                [
                    'user_id' => $user?->id ?? null,
                ]
            )
            ->withMiddleStatePosition()
            ->count($tasksCount)
            ->create()
        ;
    }
}
