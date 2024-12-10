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

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Carbon\Carbon;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class ProformaListAPITest extends APITestBase
{
    public static function provideGetProformaListCases(): iterable
    {
        return [
            'cash' => [
                'price'            => 6_512_000,
                'expiresAt'        => now()->addDays(3),
                'is_installment'   => false,
                'installmentCount' => 0,
            ],
            'installment' => [
                'price'            => 10_000_000,
                'expiresAt'        => now()->subDays(3),
                'is_installment'   => true,
                'installmentCount' => 3,
            ],
        ];
    }

    /**
     * @dataProvider provideGetProformaListCases
     */
    public function testGetProformaList(
        int $price,
        Carbon $expiresAt,
        bool $isInstallment,
        int $installmentCount,
    ): void {
        // Arrange
        $user = User::factory()
            ->verified()
            ->create()
        ;
        $this->provideProformaCart(
            user: $user,
            price: $price,
            isInstallment: $isInstallment,
            installmentCount: $installmentCount,
            expiresAt: $expiresAt
        );

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute($user))
        ;

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertCount(1, $result);
        self::assertNotEmpty($result[0]['creator']['full_name']);
        self::assertNotEmpty($result[0]['creator']['avatar_url']);
        self::assertSame($price, $result[0]['final_price']['main']);
        self::assertSame((string) $expiresAt, $result[0]['expires_at']['main']);
        self::assertSame($isInstallment, (bool) $result[0]['is_installment']);
        if ($isInstallment) {
            self::assertSame($installmentCount, $result[0]['payments_count']);
        }
    }

    private function getRoute(User $user): string
    {
        return route(
            'salesflow.receivable.api.admin.v3.proforma.index',
            [
                'mobile' => $user->mobile,
            ]
        );
    }

    private function provideProformaCart(
        User $user,
        int $price,
        bool $isInstallment,
        int $installmentCount,
        Carbon $expiresAt
    ): void {
        $cart = Cart::factory()
            ->state([
                'user_id'        => $user->id,
                'coupon_id'      => null,
                'expires_at'     => $expiresAt,
                'is_installment' => $isInstallment,
            ])
            ->forCreator()
            ->pending()
            ->proforma()
            ->create()
        ;
        CartItem::factory()
            ->forEntity([
                'price' => $price,
            ])
            ->state(
                [
                    'coupon_id' => null,
                    'cart_id'   => $cart->id,
                    'price'     => $price,
                ]
            )
            ->realPrice()
            ->create()
        ;
        if ($isInstallment) {
            Payment::factory()
                ->state(
                    [
                        'is_installment' => true,
                        'cart_id'        => $cart->id,
                        'amount'         => ($cart->final_price / $installmentCount),
                    ]
                )
                ->count($installmentCount)
                ->create();
        }
    }
}
