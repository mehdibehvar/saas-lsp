<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\Shop\Entities\Product as ShopProduct;

class HandleCartItemsAfterCartPaid
{
    /**
     * @throws EnrollmentApplicationException
     * @throws CartException
     */
    public function handle(CartPaid $event)
    {
        $cart = $event->cart;
        if (!$cart->status->isPaid()) {
            CartException::cartCannotBePaid();
        }

        /* @var CartItem $item */
        foreach ($cart->items as $item) {
            $entity = $item->entity;
            if (get_class($entity) == LMSProduct::class) {
                $this->handleLMSProduct($cart, $entity, $event->user);
            }

            if (get_class($entity) == HLMSCourse::class) {
                $this->handleHLMSCourse($cart, $entity, $event->user);
            }

            if (get_class($entity) == ShopProduct::class) {
                $this->handleShopProduct($cart, $entity, $event->user);
            }
        }
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleLMSProduct(Cart $cart, LMSProduct $entity, User $user)
    {
        Enrollment::direct($entity, $user, EnrollmentType::Product, $cart->final_price)->save();
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleHLMSCourse(Cart $cart, HLMSCourse $entity, User $user)
    {
        Enrollment::direct($entity, $user, EnrollmentType::HlmsCourse, $cart->final_price)->save();
    }

    private function handleShopProduct(Cart $cart, ShopProduct $entity, User $user)
    {
        // TODO: Handle shop product
    }
}
