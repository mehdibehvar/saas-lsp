<?php

namespace App\Modules\LMS\Entities\Product;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enums\ProductItemGiftType;

class ProductItemGift
{
    private ?array $gifts;

    public function __construct(?array $gifts)
    {
        $this->gifts = $gifts;
    }

    public function coinPackage(): ?CoinPackage
    {
        if (isset($this->gifts[ProductItemGiftType::CoinPackage->value])) {
            return CoinPackage::find($this->gifts[ProductItemGiftType::CoinPackage->value]);
        }

        return null;
    }

    public function couponPackage(): ?CouponPackage
    {
        if (isset($this->gifts[ProductItemGiftType::CouponPackage->value])) {
            return CouponPackage::find($this->gifts[ProductItemGiftType::CouponPackage->value]);
        }

        return null;
    }

    public function download(): ?Download
    {
        if (isset($this->gifts[ProductItemGiftType::Download->value])) {
            return Download::find($this->gifts[ProductItemGiftType::Download->value]);
        }

        return null;
    }

    public function product(): ?Product
    {
        if (isset($this->gifts[ProductItemGiftType::Product->value])) {
            return Product::find($this->gifts[ProductItemGiftType::Product->value]);
        }

        return null;
    }

    public function all(): array
    {
        $gifts = [];
        foreach ($this->gifts as $gift => $giftId) {
            $gifts[] = $this->getRelatedGiftObject($gift);
        }

        return $gifts;
    }

    public function assignTo(User $user): array
    {
        $givenGifts = [];
        foreach ($this->all() as $gift) {
            if ($gift instanceof CouponPackage) {
                $givenGifts['coupon_package'] = $gift->assignTo($user);
            }
            if ($gift instanceof CoinPackage) {
                $givenGifts['coin_package'] = $gift->assignTo($user);
            }
            if ($gift instanceof Download) {
                $givenGifts['download'] = $gift->assignTo($user);
            }
            if ($gift instanceof Product) {
                $givenGifts['product'] = $gift->assignTo($user);
            }
        }

        return $givenGifts;
    }

    public function toArray(): array
    {
        return $this->gifts;
    }

    private function getRelatedGiftObject(string $gift)
    {
        switch ($gift) {
            case ProductItemGiftType::CoinPackage->value:
                return $this->coinPackage();
            case ProductItemGiftType::CouponPackage->value:
                return $this->couponPackage();
            case ProductItemGiftType::Download->value:
                return $this->download();
            case ProductItemGiftType::Product->value:
                return $this->product();
        }
    }
}
