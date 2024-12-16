<?php

namespace App\Modules\SalesFlow\Receivable\Services;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Receivable\Mappers\ProformaMapper;
use App\Modules\SalesFlow\Receivable\Services\Proforma\CreateProforma;

class CartService
{
    private static $strategy;

    public static function strategy(CartType $type): self
    {
        self::$strategy = match ($type) {
            CartType::PROFORMA => resolve(CreateProforma::class)
        };

        return new self();
    }

    public static function mapper(CartType $type)
    {
        return match ($type) {
            CartType::PROFORMA => ProformaMapper::class
        };
    }

    public function execute($data): Cart
    {
        $cart = self::$strategy->execute($data);

        $cart->loadCount(['payments']);
        $cart->load(['items', 'user', 'payments']);
        $cart->creator = null;

        return $cart;
    }
}