<?php

namespace App\Modules\SalesFlow\Receivable\Tests\Feature\API\Admin\V3;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Receivable\Tests\Feature\ReceivableTestBase;
use Faker\Factory;

class ProformaStoreAPITest extends ReceivableTestBase
{
    public static function provideProformaStoreCases(): array
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'for_guests' => [
                'data' => [
                    'guest' => true,
                    'mobile' => $fakerFa->mobileNumber(),
                    'products' => [
                        ['price' => 5_900_000],
                    ],
                    'is_installment' => 0,
                    'installments' => [],
                    'total_price' => 5_900_000,
                    'final_price' => 5_900_000,
                    'discount_percentage' => 0,
                    'expires_at' => (string) now()->addDays(random_int(1, 30)),
                ]
            ],
            'cash_without_discount' => [
                'data' => [
                    'mobile' => $fakerFa->mobileNumber(),
                    'products' => [
                        ['price' => 5_900_000],
                    ],
                    'is_installment' => 0,
                    'installments' => [],
                    'total_price' => 5_900_000,
                    'final_price' => 5_900_000,
                    'discount_percentage' => 0,
                    'expires_at' => (string) now()->addDays(random_int(1, 30)),
                ]
            ],
            'cash_with_discount' => [
                'data' => [
                    'mobile' => $fakerFa->mobileNumber(),
                    'products' => [
                        ['price' => 1_500_000],
                        ['price' => 2_500_000],
                        ['price' => 1_900_000],
                    ],
                    'is_installment' => 0,
                    'installments' => [],
                    'total_price' => 5_900_000,
                    'final_price' => 4_720_000,
                    'discount_percentage' => 20,
                    'expires_at' => (string) now()->addDays(random_int(1, 30)),
                ]
            ],
            'installment_with_discount' => [
                'data' => [
                    'mobile' => $fakerFa->mobileNumber(),
                    'products' => [
                        ['price' => 1_200_000],
                        ['price' => 2_100_000],
                        ['price' => 100_000],
                    ],
                    'is_installment' => 1,
                    'installments' => [
                        [
                            'step' => 1,
                            'due_date' => (string) now()->addDays(3),
                            'amount' => 700_000,
                        ],
                        [
                            'step' => 2,
                            'due_date' => (string) now()->addMonth()->addDays(3),
                            'amount' => 500_000,
                        ],
                        [
                            'step' => 3,
                            'due_date' => (string) now()->addMonths(2)->addDays(3),
                            'amount' => 500_000,
                        ],
                    ],
                    'total_price' => 3_400_000,
                    'final_price' => 1_700_000,
                    'discount_percentage' => 50,
                    'expires_at' => (string) now()->addDays(3),
                ]
            ],
            'installment_without_discount' => [
                'data' => [
                    'mobile' => $fakerFa->mobileNumber(),
                    'products' => [
                        ['price' => 1_850_000],
                        ['price' => 500_000],
                        ['price' => 45_000_000],
                    ],
                    'is_installment' => 1,
                    'installments' => [
                        [
                            'step' => 1,
                            'due_date' => (string) now()->addDays(3),
                            'amount' => 3_050_000,
                        ],
                        [
                            'step' => 2,
                            'due_date' => (string) now()->addMonth()->addDays(3),
                            'amount' => 2_800_000,
                        ],
                        [
                            'step' => 3,
                            'due_date' => (string) now()->addMonths(2)->addDays(3),
                            'amount' => 2_000_000,
                        ],
                        [
                            'step' => 4,
                            'due_date' => (string) now()->addMonths(3)->addDays(3),
                            'amount' => 3_555_000,
                        ],
                        [
                            'step' => 5,
                            'due_date' => (string) now()->addMonths(4)->addDays(3),
                            'amount' => 2_800_000,
                        ],
                    ],
                    'total_price' => 47_350_000,
                    'final_price' => 14_205_000,
                    'discount_percentage' => 70,
                    'expires_at' => (string) now()->addDays(3),
                ]
            ],
        ];
    }

    /**
     * @dataProvider provideProformaStoreCases
    */
    public function testProformaStore(array $data): void
    {
    	// Arrange
        $forGuest = ! isset($data['guest']);
        if ($forGuest) {
            $user = User::factory()
                ->state(['mobile' => $data['mobile']])
                ->verified()
                ->create();
        }
        $products = $this->createProductsFromData($data['products']);
        foreach ($products as $product) {
            $data['entities'][] = [
                'entity_type' => $product->getMorphClass(),
                'entity_id' => $product->id,
                'quantity' => 1,
            ];
        }
        $data['is_sure'] = true;
        unset($data['products']);

    	// Act
    	$response = $this->actingAsAdmin()
    		->postJson($this->getRoute(), $data);

    	// Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertNotEmpty($result['user']);
        if ($forGuest) {
            self::assertEquals($user->id, $result['user_id']);
        }
        self::assertEquals($data['total_price'], $result['total_price']['main']);
        self::assertEquals($data['final_price'], $result['final_price']['main']);
        self::assertEquals($data['expires_at'], $result['expires_at']['main']);
        if ($data['is_installment'] === 1) {
            self::assertNotEmpty($result['payments']);
            self::assertEquals(count($data['installments']), $result['payments_count']);
            $totalInstallmentsAmount = array_sum(array_column($result['payments'], 'amount'));
            self::assertEquals($data['final_price'], $totalInstallmentsAmount);
        }
    }

    private function getRoute(): string
    {
        return route('salesflow.receivable.api.admin.v3.proforma.store');
    }
}
