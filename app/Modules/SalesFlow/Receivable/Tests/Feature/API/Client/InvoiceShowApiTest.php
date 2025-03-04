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

namespace App\Modules\SalesFlow\Receivable\Tests\Feature\API\Client;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Receivable\Tests\Feature\ReceivableTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class InvoiceShowApiTest extends ReceivableTestBase
{
    public static function provideGetInvoiceDetailsCases(): iterable
    {
        return [
            'cash' => [
                'price'          => 6_512_000,
                'items_count'    => 2,
                'is_installment' => false,
            ],
            'installment' => [
                'price'          => 10_000_000,
                'items_count'    => 1,
                'is_installment' => true,
            ],
        ];
    }

    /**
     * @dataProvider provideGetInvoiceDetailsCases
     */
    public function testGetInvoiceDetails(
        int $price,
        int $itemsCount,
        bool $isInstallment,
    ): void {
        // Arrange
        $user = User::factory()
            ->verified()
            ->create()
        ;
        $cart = $this->provideCart($user, $itemsCount, $price, $isInstallment);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($cart))
        ;

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertSame($user->id, $result['user_id']);
        self::assertSame($price, $result['final_price']['main']);
        self::assertSame($itemsCount, $result['items_count']);
        self::assertSame($isInstallment, $result['is_installment']);
    }

    private function getRoute(Cart $cart): string
    {
        return route(
            'salesflow.receivable.api.client.v3.invoice.show',
            [
                'id'       => $cart->id,
                'includes' => implode(',', ['items', 'items.entity']),
                'withCount' => implode(',', ['items', 'payments']),
            ]
        );
    }
}
