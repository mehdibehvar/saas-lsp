<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\LMS\Product\Events\EnrolledProduct;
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
    public function handle(CartPaid $event): void
    {
        $user = $event->user;
        $cart = $event->cart;
        $payment = $event->payment;
        if (! $cart->status->isPaid()) {
            throw CartException::cartHasAlreadyPaid();
        }

        /** @var CartItem $item */
        foreach ($cart->items()->with('cart', 'cart.coupon')->get() as $item) {
            $entity = $item->entity;
            $handlerMethod = $this->getHandlerMethod($item->entity);
            $this->{$handlerMethod}($item, $entity, $user, $payment);
        }
    }

    private function getHandlerMethod($entity)
    {
        return match (\get_class($entity)) {
            LMSProduct::class => 'handleLMSProduct',
            HLMSCourse::class => 'handleHLMSCourse',
            ShopProduct::class => 'handleShopProduct',
        };
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleLMSProduct(CartItem $item, LMSProduct $entity, User $user, Payment $payment): void
    {
        $enrollmentService = new EnrollmentService($entity, $user, EnrollmentType::Product);
        $enroll = $enrollmentService
            ->setPayAmount($item->final_price)
            ->setCartId($item->cart_id)
            ->save();

        event(new EnrolledLMSProduct($entity, $user));
        event(new EnrolledProduct($enroll, $user));
    }

    /**
     * @throws EnrollmentApplicationException
     */
    private function handleHLMSCourse(CartItem $item, HLMSCourse $entity, User $user, Payment $payment): void
    {
        $enrollmentService = new EnrollmentService($entity, $user, EnrollmentType::HlmsCourse);
        $enroll = $enrollmentService
            ->setPayAmount($item->final_price)
            ->setCartId($item->cart_id)
            ->save();

        event(new EnrolledHLMSCourse($entity, $user));
        event(new EnrolledProduct($enroll, $user));
    }

    private function handleShopProduct(CartItem $item, ShopProduct $entity, User $user, Payment $payment): void
    {
        ShopOrder::direct($item, $user, $payment)->update([
            'payment_status' => OrderPaymentStatus::Succeeded->value,
        ]);
    }
}
