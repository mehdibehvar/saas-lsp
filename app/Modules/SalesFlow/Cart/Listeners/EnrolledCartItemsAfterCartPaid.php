<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\Shop\Entities\Order as ShopOrder;
use App\Modules\Shop\Entities\Product as ShopProduct;
use Exception;
use Illuminate\Support\Facades\Log;

class EnrolledCartItemsAfterCartPaid
{
    /**
     * @throws EnrollmentApplicationException
     * @throws CartException
     */
    public function handle(CartPaid $event)
    {
        $user = $event->user;
        $cart = $event->cart;
        if (!$cart->status->isPaid()) {
            CartException::cartCannotBePaid();
        }

        /* @var CartItem $item */
        foreach ($cart->items()->with('cart', 'cart.coupon')->get() as $item) {
            $entity = $item->entity;
            if (get_class($entity) == LMSProduct::class) {
                $this->handleLMSProduct($item, $entity, $user);
                event(new EnrolledLMSProduct($entity, $user));
            }

            if (get_class($entity) == HLMSCourse::class) {
                $this->handleHLMSCourse($item, $entity, $user);
                event(new EnrolledHLMSCourse($entity, $user));
            }

            if (get_class($entity) == ShopProduct::class) {
                $this->handleShopProduct($item, $entity, $user);
            }
        }

        try {
            event(new SalesFlowCompleted($cart, $user));
        }catch (Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));
        }
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleLMSProduct(CartItem $item, LMSProduct $entity, User $user)
    {
        Enrollment::direct($entity, $user, EnrollmentType::Product, $item->amountPaidForThisItem())->save();
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleHLMSCourse(CartItem $item, HLMSCourse $entity, User $user)
    {
        Enrollment::direct($entity, $user, EnrollmentType::HlmsCourse, $item->amountPaidForThisItem())->save();
    }

    private function handleShopProduct(CartItem $item, ShopProduct $entity, User $user)
    {
        ShopOrder::direct($item, $user)->save();
    }
}
