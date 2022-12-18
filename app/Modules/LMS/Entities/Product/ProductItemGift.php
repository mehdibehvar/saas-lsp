<?php

namespace App\Modules\Product\Models\Product;

use App\Modules\Gamification\Models\CoinPackage;
use App\Modules\Gamification\Models\CouponPackage;
use App\Modules\Gamification\Models\Download;
use App\Modules\User\User;

class ProductItemGift
{
    private ?array $gifts;

    public function __construct(?array $gifts)
    {
        $this->gifts = $gifts;
    }

    public function coinPackage(): ?CoinPackage
    {
        if (isset($this->gifts[ProductItemGiftType::COIN_PACKAGE()->key()])) {
            return CoinPackage::find($this->gifts[ProductItemGiftType::COIN_PACKAGE()->key()]);
        }

        return null;
    }

    public function couponPackage(): ?CouponPackage
    {
        if (isset($this->gifts[ProductItemGiftType::COUPON_PACKAGE()->key()])) {
            return CouponPackage::find($this->gifts[ProductItemGiftType::COUPON_PACKAGE()->key()]);
        }

        return null;
    }

    public function download(): ?Download
    {
        if (isset($this->gifts[ProductItemGiftType::DOWNLOAD()->key()])) {
            return Download::find($this->gifts[ProductItemGiftType::DOWNLOAD()->key()]);
        }

        return null;
    }

    public function product(): ?Product
    {
        if (isset($this->gifts[ProductItemGiftType::PRODUCT()->key()])) {
            return Product::find($this->gifts[ProductItemGiftType::PRODUCT()->key()]);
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
            if($gift instanceof CoinPackage){
                $givenGifts['coin_package'] = $gift->assignTo($user);
            }
            if($gift instanceof Download){
                $givenGifts['download'] = $gift->assignTo($user);
            }
            if($gift instanceof Product){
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
            case ProductItemGiftType::COIN_PACKAGE()->key():
                return $this->coinPackage();
            case ProductItemGiftType::COUPON_PACKAGE()->key():
                return $this->couponPackage();
            case ProductItemGiftType::DOWNLOAD()->key():
                return $this->download();
            case ProductItemGiftType::PRODUCT()->key():
                return $this->product();
        }
    }
}