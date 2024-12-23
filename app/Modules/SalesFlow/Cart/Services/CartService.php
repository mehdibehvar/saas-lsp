<?php

namespace App\Modules\SalesFlow\Cart\Services;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\DTOs\CartItemDTO;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Utilities\CartItemPriceUtility;
use App\Modules\SalesFlow\Receivable\Mappers\ProformaMapper;
use App\Modules\SalesFlow\Receivable\Services\Proforma\CreateProforma;
use Illuminate\Support\Facades\DB;

class CartService
{
    private function strategy(CartType $type)
    {
        return match ($type) {
            CartType::PROFORMA => resolve(CreateProforma::class)
        };
    }

    private function mapper(CartType $type, User $creator, array $data)
    {
        return match ($type) {
            CartType::PROFORMA => ProformaMapper::requestMap(collect($data), $creator)
        };
    }

    public function create(User $creator, array $data): Cart
    {
        DB::beginTransaction();
        try {
            $type = CartType::tryFrom($data['type']);

            $data = $this->mapper($type, $creator, $data);

            $cart = $this->strategy($type)->create($data);

            $cart->loadCount(['payments']);
            $cart->load(['items', 'user', 'payments']);
            $cart->creator = null;

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }

        return $cart;
    }

    public function addItem(CartItemDTO $data): CartItem
    {
        $cartItem = new CartItem();
        $cartItem->cart()->associate($data->cart);
        $cartItem->entity()->associate($data->entity);

        $cartItem->quantity    = $data->quantity;
        $price                 = CartItemPriceUtility::getPriceEntity($data->entity);
        $cartItem->price       = $price * $data->quantity;
        $cartItem->final_price = CartItemPriceUtility::calculateFinalPrice($cartItem->price, $data->cart);
        $cartItem->save();

        event(new AddedItemToCart($data->cart, $cartItem, $data->cart->user));

        return $cartItem;
    }
}