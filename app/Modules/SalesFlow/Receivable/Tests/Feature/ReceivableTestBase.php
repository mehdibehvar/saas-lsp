<?php

namespace App\Modules\SalesFlow\Receivable\Tests\Feature;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Tests\APITestBase;

class ReceivableTestBase extends APITestBase
{
    use WithFaker;

    protected function provideCart(
        User    $user,
        int     $itemsCount = 1,
        ?int    $price = null,
        ?bool   $isInstallment = null,
        ?int    $installmentCount = null,
        ?Carbon $expiresAt = null,
    ): ?Cart {
        if ($itemsCount === 0) {
            return null;
        }

        $price = $price ?? $this->faker->numberBetween(100000, 99999999);
        $expiresAt = $expiresAt ?? $this->faker->dateTime;
        $cart = $this->createCart($user, $expiresAt, $isInstallment);

        $priceItem = $price / $itemsCount;
        $products = $this->createProducts($priceItem, $itemsCount);
        foreach ($products as $product) {
            $this->createCartItem($product, $cart, $priceItem);
        }

        if ($isInstallment) {
            $this->createPayments($cart, $installmentCount);
        }

        return $cart;
    }

    protected function createPayments($cart, ?int $installmentCount): void
    {
        Payment::factory()
            ->state(
                [
                    'is_installment' => true,
                    'cart_id' => $cart->id,
                    'amount' => ($cart->final_price / ($installmentCount ?? 1)),
                ]
            )
            ->count($installmentCount)
            ->create()
        ;
    }

    protected function createCartItem($product, $cart, int $price): CartItem
    {
        return CartItem::factory()
            ->state(
                [
                    'coupon_id' => null,
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                    'cart_id' => $cart->id,
                    'price' => $price,
                ]
            )
            ->realPrice()
            ->create();
    }

    protected function createProducts(float $priceItem, int $itemsCount): Product|Collection
    {
        return Product::factory()
            ->state(fn(array $attributes) => [
                'price' => $priceItem,
            ])
            ->count($itemsCount)
            ->create()
        ;
    }

    protected function createProductsFromData(array $productData): Collection
    {
        $products = collect();
        foreach ($productData as $product) {
            $products->push(
                Product::factory()
                    ->state(fn(array $attributes) => [
                        'price' => $product['price'],
                    ])
                    ->create()
            );
        }

        return $products;
    }

    protected function createCart(User $user, \DateTime|Carbon $expiresAt, ?bool $isInstallment)
    {
        return Cart::factory()
            ->state(fn(array $attributes) => [
                'user_id' => $user->id,
                'coupon_id' => null,
                'expires_at' => $expiresAt,
                'is_installment' => $isInstallment ?? random_int(0, 1),
                'type' => Arr::random([CartType::PROFORMA, CartType::INVOICE]),
            ])
            ->pending()
            ->forCreator()
            ->create()
        ;
    }
}
