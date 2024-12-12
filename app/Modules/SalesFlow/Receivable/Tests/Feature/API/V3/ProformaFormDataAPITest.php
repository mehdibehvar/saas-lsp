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

namespace App\Modules\SalesFlow\Receivable\Tests\Feature\API\V3;

use App\Core\BPMS\Entities\Task;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartBuilder;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class ProformaFormDataAPITest extends APITestBase
{
    use WithFaker;

    public static function provideGetFormDataCases(): iterable
    {
        return [
            'without_any_tasks' => [
                'daysWithUs'       => 3,
                'enrollmentsCount' => 2,
                'productsCount'    => 2,
                'taskCount'        => 0,
            ],
            'without_any_carts' => [
                'daysWithUs'       => 7,
                'enrollmentsCount' => 1,
                'productsCount'    => 0,
                'taskCount'        => 2,
            ],
            'with_carts_and_tasks' => [
                'daysWithUs'       => 9,
                'enrollmentsCount' => 0,
                'productsCount'    => 1,
                'taskCount'        => 2,
            ],
            'without_any_items' => [
                'daysWithUs'       => 25,
                'enrollmentsCount' => 0,
                'productsCount'    => 0,
                'taskCount'        => 0,
            ],
        ];
    }

    /**
     * @dataProvider provideGetFormDataCases
     *
     * @param mixed $daysWithUs
     * @param mixed $enrollmentsCount
     * @param mixed $productsCount
     * @param mixed $tasksCount
     *
     * @throws \Exception
     */
    public function testGetFormData(
        int $daysWithUs,
        int $enrollmentsCount,
        int $productsCount,
        int $tasksCount,
    ): void {
        // Arrange
        $fullName = $this->faker('fa_IR')->name;
        $mobile   = $this->faker('fa_IR')->mobileNumber();
        $user     = $this->provideUser($enrollmentsCount, $daysWithUs, $fullName, $mobile);
        $this->provideCart($user, $productsCount);
        $this->provideTasks($user, $tasksCount);

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute($user))
        ;

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertSame($enrollmentsCount, $result['enrollments_count']);
        self::assertSame($daysWithUs, $result['days_with_us']);
        self::assertSame($fullName, $result['full_name']);
        self::assertSame($mobile, $result['mobile']);

        self::assertTrue(isset($result['products']));
        self::assertSame($productsCount + $tasksCount, $result['total']['count']);
    }

    public function testGetFormForGuests(): void
    {
        // Arrange
        $fullName  = $this->faker('fa_IR')->name;
        $mobile    = $this->faker('fa_IR')->mobileNumber();
        $taskCount = 3;
        $tasks     = Task::factory()
            ->state(
                [
                    'full_name' => $fullName,
                    'mobile'    => $mobile,
                ]
            )
            ->count($taskCount)
            ->create()
        ;

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute($tasks->first()))
        ;

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertSame($fullName, $result['full_name']);
        self::assertSame($mobile, $result['mobile']);

        self::assertTrue(isset($result['products']));
        self::assertSame($taskCount, $result['total']['count']);
    }

    private function getRoute(Task|User $entity): string
    {
        return route(
            'salesflow.receivable.api.admin.v3.proforma.formData',
            [
                'mobile' => $entity->mobile,
            ]
        );
    }

    private function provideUser(
        int $enrollmentsCount,
        int $daysWithUs,
        string $fullName,
        string $mobile
    ): User {
        return User::factory()
            ->state([
                'display_name' => $fullName,
                'real_name'    => $fullName,
                'mobile'       => $mobile,
            ])
            ->hasEnrollments($enrollmentsCount)
            ->create(
                [
                    'created_at' => now()->subDays($daysWithUs),
                ]
            )
        ;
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

        if (!isset($response)) {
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
            ->create();
    }
}
