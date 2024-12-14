<?php

declare(strict_types = 1);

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

namespace App\Modules\LMS\Enrollment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Utilities\Lang;

class EnrollmentException extends BusinessException
{
    private const USER_DOES_NOT_HAVE_ACCESS_TO_PRODUCT = 'شما دسترسی به این محصول را ندارید';

    private const ALREADY_ENROLLED = 'کاربر %s در دوره "%s" قبلا ثبت نام شده است.';

    private const PRODUCT_IS_NOT_FREE = 'این محصول رایگان نیست';

    private const ONLY_DEMO_ENROLLMENTS_CAN_BE_CONVERTED_TO_PAID = 'تنها دمو میتواند به پرداخت شده تیدیل شود';

    private const CAN_NOT_BE_DEMOED = 'امکان ثبت نام دمو در این محصول وجود ندارد';

    private const PRODUCT_ARE_NOT_MATCH = 'محصولات همخوانی ندارند';

    private const ENROLLMENT_IS_ALREADY_REFUNDED = 'ثبت نام از پیش ثبت انصراف شده است';

    private const PAY_AMOUNT_CAN_NOT_BE_MORE_THAN_PRODUCT = 'قیمت وارد شده بیشتر از قیمت محصول "%s" با قیمت "%s" می باشد';

    private const PAY_AMOUNT_CAN_NOT_BE_UNDER_ZERO = 'قیمت نمیتواند کمتر از صفر باشد';

    private const INVALID_CART_ID = 'آیدی وارد شده برای cart id نامعتبر است';

    public static function userDoesNotHaveAccessToProduct(): self
    {
        return new self(self::USER_DOES_NOT_HAVE_ACCESS_TO_PRODUCT);
    }

    public static function alreadyEnrolled(?string $userName, string $entityName): self
    {
        return new self(sprintf(self::ALREADY_ENROLLED, $userName, $entityName));
    }

    public static function productIsNotFree(): self
    {
        return new self(self::PRODUCT_IS_NOT_FREE);
    }

    public static function onlyDemoEnrollmentsCanBeConvertedToPaid(): self
    {
        return new self(self::ONLY_DEMO_ENROLLMENTS_CAN_BE_CONVERTED_TO_PAID);
    }

    public static function canNotBeDemoed(): self
    {
        return new self(self::CAN_NOT_BE_DEMOED);
    }

    public static function productAreNotMatch(): self
    {
        return new self(self::PRODUCT_ARE_NOT_MATCH);
    }

    public static function enrollmentIsAlreadyRefunded(): self
    {
        return new self(self::ENROLLMENT_IS_ALREADY_REFUNDED);
    }

    public static function payAmountCanNotBeMoreThanProduct(string $productTitle, int $productPrice): self
    {
        return new self(
            sprintf(
                self::PAY_AMOUNT_CAN_NOT_BE_MORE_THAN_PRODUCT,
                $productTitle,
                Lang::toPersian($productPrice)
            )
        );
    }

    public static function payAmountCanNotBeUnderZero(): self
    {
        return new self(self::PAY_AMOUNT_CAN_NOT_BE_UNDER_ZERO);
    }

    public static function invalidCartId(): self
    {
        return new self(self::INVALID_CART_ID);
    }
}
