<?php

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\Shop\Entities\Order as ShopOrder;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Shop\Enums\OrderPaymentStatus;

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
        $payment = $event->payment;
        if (!$cart->status->isPaid()) {
            CartException::cartCannotBePaid();
        }

        /** @var CartItem $item */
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
                $this->handleShopProduct($item, $entity, $user, $payment);
            }
        }
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleLMSProduct(CartItem $item, LMSProduct $entity, User $user)
    {
        $enrollmentService = new EnrollmentService($entity, $user, EnrollmentType::Product);
        $enrollmentService->setPayAmount(((int)$item->final_price));
        $enrollmentService->save();
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleHLMSCourse(CartItem $item, HLMSCourse $entity, User $user)
    {
        $enrollmentService = new EnrollmentService($entity, $user, EnrollmentType::HlmsCourse);
        $enrollmentService->setPayAmount(((int)$item->final_price));
        $enrollmentService->save();
    }

    private function handleShopProduct(CartItem $item, ShopProduct $entity, User $user, Payment $payment)
    {
        ShopOrder::direct($item, $user, $payment)->update([
            'payment_status' => OrderPaymentStatus::Succeeded->value,
        ]);
    }
}
