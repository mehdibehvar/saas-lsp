<?php

namespace App\Modules\LMS\Product\Entities;



use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Enums\ProductItemGiftType;

class ProductItemGift
{
    private ?array $gifts;

    public function __construct(?array $gifts)
    {
        $this->gifts = $gifts;
    }

    public function coinPackage(): ?\App\Modules\LMS\Entities\Product\CoinPackage
    {
        if (isset($this->gifts[ProductItemGiftType::CoinPackage->value])) {
            return \App\Modules\LMS\Entities\Product\CoinPackage::find($this->gifts[ProductItemGiftType::CoinPackage->value]);
        }

        return null;
    }

    public function couponPackage(): ?\App\Modules\LMS\Entities\Product\CouponPackage
    {
        if (isset($this->gifts[ProductItemGiftType::CouponPackage->value])) {
            return \App\Modules\LMS\Entities\Product\CouponPackage::find($this->gifts[ProductItemGiftType::CouponPackage->value]);
        }

        return null;
    }

    public function download(): ?\App\Modules\LMS\Entities\Product\Download
    {
        if (isset($this->gifts[ProductItemGiftType::Download->value])) {
            return \App\Modules\LMS\Entities\Product\Download::find($this->gifts[ProductItemGiftType::Download->value]);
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
            if ($gift instanceof \App\Modules\LMS\Entities\Product\CouponPackage) {
                $givenGifts['coupon_package'] = $gift->assignTo($user);
            }
            if ($gift instanceof \App\Modules\LMS\Entities\Product\CoinPackage) {
                $givenGifts['coin_package'] = $gift->assignTo($user);
            }
            if ($gift instanceof \App\Modules\LMS\Entities\Product\Download) {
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
