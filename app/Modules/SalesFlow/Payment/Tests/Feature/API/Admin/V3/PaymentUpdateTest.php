<?php

namespace App\Modules\SalesFlow\Payment\Tests\Feature\API\Admin\V3;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Tests\APITestBase;

final class PaymentUpdateTest extends APITestBase
{
    public function test_payment_update_marks_related_carts_as_canceled(): void
    {
        // Arrange
        $user = User::factory()->create();
        $products = Product::factory()->count(2)->create();

        $proforma = Cart::factory()->for($user)->asProforma()->asPending()->create();
        CartItem::factory()
            ->count(2)
            ->sequence(
                ['entity_id' => $products[0]->id, 'entity_type' => $products[0]->getMorphClass()],
                ['entity_id' => $products[1]->id, 'entity_type' => $products[1]->getMorphClass()]
            )
            ->for($proforma)
            ->create();

        $proforma1 = Cart::factory()->for($user)->asProforma()->asDraft()->create();
        CartItem::factory()
            ->count(2)
            ->sequence(
                ['entity_id' => $products[0]->id, 'entity_type' => $products[0]->getMorphClass()],
                ['entity_id' => $products[1]->id, 'entity_type' => $products[1]->getMorphClass()]
            )
            ->for($proforma1)
            ->create();

        $cart = Cart::factory()->for($user)->asCart()->asDraft()->create();
        CartItem::factory()
            ->count(2)
            ->sequence(
                ['entity_id' => $products[0]->id, 'entity_type' => $products[0]->getMorphClass()],
                ['entity_id' => $products[1]->id, 'entity_type' => $products[1]->getMorphClass()]
            )
            ->for($cart)
            ->create();

        $payment = Payment::factory()->for($proforma)->asUnpaid()->create();

        $data = [
            'comment' => 'description',
            'status' => true
        ];
        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute($payment->id), $data)
        ;

        // Assert
        $response->assertOk();
        $this->assertDatabaseHas($payment->getTable(), [
            'id' => $payment->id,
            'status' => PaymentStatus::PAID,
        ]);
        $this->assertDatabaseHas($proforma1->getTable(), [
            'id' => $proforma1->id,
            'status' => CartStatus::CANCELED,
        ]);
        $this->assertDatabaseHas($cart->getTable(), [
            'id' => $cart->id,
            'status' => CartStatus::CANCELED,
        ]);
    }

    private function getRoute(int $id): string
    {
        return route('salesflow.payment.api.admin.v3.payment.update', $id);
    }
}
