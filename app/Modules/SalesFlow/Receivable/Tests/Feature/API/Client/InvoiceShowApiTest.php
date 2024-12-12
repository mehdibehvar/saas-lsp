<?php

namespace App\Modules\SalesFlow\Receivable\Tests\Feature\API\Client;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Receivable\Tests\Feature\ReceivableTestBase;

class InvoiceShowApiTest extends ReceivableTestBase
{
    public static function provideGetInvoiceDetailsCases(): iterable
    {
        return [
            'cash' => [
                'price' => 6_512_000,
                'items_count' => 2,
                'is_installment' => false,
            ],
            'installment' => [
                'price' => 10_000_000,
                'items_count' => 1,
                'is_installment' => true,
            ],
        ];
    }

    /**
     * @dataProvider provideGetInvoiceDetailsCases
     */
    public function testGetInvoiceDetails(
        int  $price,
        int  $itemsCount,
        bool $isInstallment,
    ): void {
        // Arrange
        $user = User::factory()
            ->verified()
            ->create();
        $cart = $this->provideCart($user, $itemsCount, $price, $isInstallment);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($cart));

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertEquals($user->id, $result['user_id']);
        self::assertEquals($price, $result['final_price']);
        self::assertEquals($itemsCount, $result['items_count']);
        self::assertEquals($isInstallment, $result['is_installment']);
    }

    private function getRoute(Cart $cart): string
    {
        return route(
            'salesflow.receivable.api.client.v3.invoice.show',
            [
                'id' => $cart->id,
                'includes' => implode(',', ['items', 'items.entity']),
            ]
        );
    }
}
