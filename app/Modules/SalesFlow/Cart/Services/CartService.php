<?php

namespace App\Modules\SalesFlow\Cart\Services;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\DTOs\CartItemDTO;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Cart\Utilities\CartItemPriceUtility;
use App\Modules\SalesFlow\Receivable\Events\ProformaApproved;
use App\Modules\SalesFlow\Receivable\Events\ProformaCanceled;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;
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

    //TODO: should change $data type -> specific strong type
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

    public function update(User $checker, Cart $cart, CartStatus $status): Cart
    {
        if ($cart->type !== CartType::PROFORMA) {
            throw ProformaException::invalidProformaType();
        }
        if ($cart->status !== CartStatus::DRAFT) {
            throw ProformaException::proformaAlreadyDetermineStatus();
        }

        $cart->update([
            'status' => $status,
            'checked_by' => $checker->id,
            'checked_at' => now()
        ]);

        if ($status->isCanceled()) {
            event(new ProformaCanceled($cart, $cart->user));
        } else {
            event(new ProformaApproved($cart, $cart->user));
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

    public function cancel(User $user, array $types, array $statuses): void
    {
        resolve(CartRepository::class)
            ->where('user_id', $user->id)
            ->whereIn('type', $types)
            ->whereIn('status', $statuses)
            ->updateAll([
                'status' => CartStatus::CANCELED
            ]);
    }

    public function cancelCartsWithSameItems(Cart $cart, array $types, array $statuses): void
    {
        resolve(CartRepository::class)
            ->where('user_id', $cart->user_id)
            ->where('id', '!=', $cart->id)
            ->whereIn('type', $types)
            ->whereIn('status', $statuses)
            ->whereHas('items', function ($query) use ($cart) {
                $itemsConditions = $cart->items->map(fn($item) => [
                    'entity_type' => $item->entity_type,
                    'entity_id' => $item->entity_id,
                ])->toArray();

                $query->where(function ($query) use ($itemsConditions) {
                    foreach ($itemsConditions as $condition) {
                        $query->orWhere(function ($query) use ($condition) {
                            $query->where('entity_type', $condition['entity_type'])
                                ->where('entity_id', $condition['entity_id']);
                        });
                    }
                });

            })
            ->updateAll([
                'status' => CartStatus::CANCELED
            ]);
    }
}
