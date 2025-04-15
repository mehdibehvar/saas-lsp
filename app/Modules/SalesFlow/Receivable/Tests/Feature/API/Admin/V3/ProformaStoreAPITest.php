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

namespace App\Modules\SalesFlow\Receivable\Tests\Feature\API\Admin\V3;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Receivable\Tests\Feature\ReceivableTestBase;
use Carbon\Carbon;
use Faker\Factory;

/**
 * @internal
 *
 * @coversNothing
 */
final class ProformaStoreAPITest extends ReceivableTestBase
{
    public static function provideProformaStoreCases(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'for_guests' => [
                'data' => [
                    'guest'    => true,
                    'type'     => CartType::PROFORMA,
                    'mobile'   => $fakerFa->mobileNumber(),
                    'products' => [
                        [
                            'price' => 5_900_000,
                        ],
                    ],
                    'is_installment'      => 0,
                    'installments'        => [],
                    'total_price'         => 5_900_000,
                    'final_price'         => 5_900_000,
                    'discount_percentage' => 0,
                    'expires_at'          => (string) now()->addDays(random_int(1, 30)),
                    'due_date'            => (string) now()->addDays(random_int(1, 30)),
                ],
            ],
            'cash_without_discount' => [
                'data' => [
                    'type'     => CartType::PROFORMA,
                    'mobile'   => $fakerFa->mobileNumber(),
                    'products' => [
                        [
                            'price' => 5_900_000,
                        ],
                    ],
                    'is_installment'      => 0,
                    'installments'        => [],
                    'total_price'         => 5_900_000,
                    'final_price'         => 5_900_000,
                    'discount_percentage' => 0,
                    'expires_at'          => (string) now()->addDays(random_int(1, 30)),
                    'due_date'            => (string) now()->addDays(random_int(1, 30)),
                ],
            ],
            'cash_with_discount' => [
                'data' => [
                    'type'     => CartType::PROFORMA,
                    'mobile'   => $fakerFa->mobileNumber(),
                    'products' => [
                        [
                            'price' => 1_500_000,
                        ],
                        [
                            'price' => 2_500_000,
                        ],
                        [
                            'price' => 1_900_000,
                        ],
                    ],
                    'is_installment'      => 0,
                    'installments'        => [],
                    'total_price'         => 5_900_000,
                    'final_price'         => 4_720_000,
                    'discount_amount'     => 1_180_000,
                    'expires_at'          => (string) now()->addDays(random_int(1, 30)),
                    'due_date'            => (string) now()->addDays(random_int(1, 30)),
                ],
            ],
            'installment_with_discount' => [
                'data' => [
                    'type'     => CartType::PROFORMA,
                    'mobile'   => $fakerFa->mobileNumber(),
                    'products' => [
                        [
                            'price' => 1_200_000,
                        ],
                        [
                            'price' => 2_100_000,
                        ],
                        [
                            'price' => 100_000,
                        ],
                    ],
                    'is_installment' => 1,
                    'installments'   => [
                        [
                            'step'     => 1,
                            'date' => (string) now()->addDays(3),
                            'amount'   => 700_000,
                        ],
                        [
                            'step'     => 2,
                            'date' => (string) now()->addMonth()->addDays(3),
                            'amount'   => 500_000,
                        ],
                        [
                            'step'     => 3,
                            'date' => (string) now()->addMonths(2)->addDays(3),
                            'amount'   => 500_000,
                        ],
                    ],
                    'total_price'         => 3_400_000,
                    'final_price'         => 1_700_000,
                    'discount_amount'     => 1_700_000,
                    'expires_at'          => (string) now()->addDays(3),
                ],
            ],
            'installment_without_discount' => [
                'data' => [
                    'type'     => CartType::PROFORMA,
                    'mobile'   => $fakerFa->mobileNumber(),
                    'products' => [
                        [
                            'price' => 1_850_000,
                        ],
                        [
                            'price' => 500_000,
                        ],
                        [
                            'price' => 45_000_000,
                        ],
                    ],
                    'is_installment' => 1,
                    'installments'   => [
                        [
                            'step'     => 1,
                            'date' => (string) now()->addDays(3),
                            'amount'   => 3_050_000,
                        ],
                        [
                            'step'     => 2,
                            'date' => (string) now()->addMonth()->addDays(3),
                            'amount'   => 2_800_000,
                        ],
                        [
                            'step'     => 3,
                            'date' => (string) now()->addMonths(2)->addDays(3),
                            'amount'   => 2_000_000,
                        ],
                        [
                            'step'     => 4,
                            'date' => (string) now()->addMonths(3)->addDays(3),
                            'amount'   => 3_555_000,
                        ],
                        [
                            'step'     => 5,
                            'date' => (string) now()->addMonths(4)->addDays(3),
                            'amount'   => 2_800_000,
                        ],
                    ],
                    'total_price'         => 47_350_000,
                    'final_price'         => 14_205_000,
                    'discount_amount'     => 33_145_000,
                    'expires_at'          => (string) now()->addDays(3),
                ],
            ],
        ];
    }

    /**
     * @dataProvider provideProformaStoreCases
     */
    public function test_proforma_store(array $data): void
    {
        // Arrange
        $forGuest = isset($data['guest']);
        if (! $forGuest) {
            $user = $this->createUser(userData: ['mobile' => $data['mobile']]);
        }
        $products = $this->createProductsFromData($data['products']);
        foreach ($products as $product) {
            $data['entities'][] = [
                'entity_type' => $product->getMorphClass(),
                'entity_id'   => $product->id,
                'quantity'    => 1,
            ];
        }
        $data['is_sure'] = true;
        unset($data['products']);

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), $data)
        ;

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertNotEmpty($result['user']);
        if (! $forGuest) {
            self::assertSame($user->id, $result['user_id']);
        }
        self::assertSame($data['total_price'], $result['total_price']['main']);
        self::assertSame($data['final_price'], $result['final_price']['main']);
        self::assertSame(
            (string) Carbon::parse($data['expires_at'])->endOfDay(),
            $result['expires_at']['main']
        );
        if (1 === $data['is_installment']) {
            self::assertNotEmpty($result['payments']);
            self::assertSame(\count($data['installments']), $result['payments_count']);
            $totalInstallmentsAmount = array_sum(
                array_column($result['payments'], 'amount')
            );
            self::assertSame($data['final_price'], $totalInstallmentsAmount);
        }
    }

    public function test_creating_proforma_cancels_existing_draft_and_pending_carts()
    {
        // Arrange
        $user = User::factory()->create();
        $cart = Cart::factory()->for($user)->asCart()->asDraft()->has(CartItem::factory()->count(2), 'items')->create();
        $proforma = Cart::factory()->for($user)->asProforma()->asDraft()->has(CartItem::factory()->count(2), 'items')->create();
        $products = Product::factory()
            ->state(fn (array $attributes) => [
                'price' => 500_000,
            ])
            ->count(2)
            ->create();

        $data = [
            'type'                => CartType::PROFORMA,
            'mobile'              => $user->mobile,
            'is_installment'      => 0,
            'installments'        => [],
            'total_price'         => 1_000_000,
            'final_price'         => 1_000_000,
            'discount_amount'     => 0,
            'expires_at'          => (string) now()->addDays(random_int(1, 30)),
            'due_date'            => (string) now()->addDays(random_int(1, 30)),
            'is_sure'             => true
        ];
        foreach ($products as $product) {
            $data['entities'][] = [
                'entity_type' => $product->getMorphClass(),
                'entity_id'   => $product->id,
                'quantity'    => 1,
            ];
        }

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), $data)
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas($proforma->getTable(), [
            'id' => $proforma->id,
            'status' => $proforma->status,
        ]);
        $this->assertDatabaseHas($cart->getTable(), [
            'id' => $cart->id,
            'status' => CartStatus::CANCELED,
        ]);
    }

    public function test_cannot_create_proforma_for_self()
    {
        // Arrange
        $user = User::factory()->create();
        $products = Product::factory()
            ->state(fn (array $attributes) => [
                'price' => 500_000,
            ])
            ->count(2)
            ->create();

        $data = [
            'type'                => CartType::PROFORMA,
            'mobile'              => $user->mobile,
            'is_installment'      => 0,
            'installments'        => [],
            'total_price'         => 1_000_000,
            'final_price'         => 1_000_000,
            'discount_amount'     => 0,
            'expires_at'          => (string) now()->addDays(random_int(1, 30)),
            'is_sure'             => true
        ];
        foreach ($products as $product) {
            $data['entities'][] = [
                'entity_type' => $product->getMorphClass(),
                'entity_id'   => $product->id,
                'quantity'    => 1,
            ];
        }

        // Act
        $response = $this->actingAsAdmin($user)
            ->postJson($this->getRoute(), $data)
        ;

        // Assert
        $response->assertForbidden();
    }

    private function getRoute(): string
    {
        return route('salesflow.receivable.api.admin.v3.cart.store');
    }
}
