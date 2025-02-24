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

namespace App\Modules\SalesFlow\Receivable\Exceptions;

use App\Exceptions\BusinessException;
use App\Exceptions\HttpStatusCodeEnum;
use App\Modules\HLMS\Entities\Course as HlmsCourse;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;

class ProformaException extends BusinessException
{
    private const TOTAL_INSTALLMENTS_MISMATCH = 'مجموع مبلغ اقساط با قیمت نهایی سبد مطابقت ندارد';

    private const TOTAL_PRICE_MISMATCH = 'مجموع مبلغ با قیمت نهایی سبد مطابقت ندارد';

    private const DEFAULT_GATEWAY_NOT_FOUND = 'درگاه پرداختی برای ایجاد اقساط یافت نشد، لطفا از بخش درگاه ها یک درگاه پیش فرض اضافه کنید';

    private const SELECTED_ENTITY_NOT_FOUND = 'محصول انتخاب شده یافت نشد';

    private const SELF_INVOICING = 'شما نمی توانید برای خودتان پیش فاکتور صادر کنید';

    private const INVALID_MOBILE = 'موبایل وارد شده نامعتبر می باشد';

    private const EXISTS_DUPLICATED_ENTITY = 'لیست محصولات انتخاب شده شامل محصول تکراری می باشد، لطفا محصول تکراری را حذف کنید';

    private const USER_HAVE_ALREADY_ENROLLED = 'کاربر مورد نظر محصول %s رو قبلا خریداری کرده است';

    private const INVALID_PROFORMA_TYPE = 'نوع سبد ارسال شده مغایرت دارد.';

    private const PROFORMA_ALREADY_DETERMINE_STATUS = 'این پیش فاکتور قبلا تعیین تکلیف شده است.';
    private const PROFORMA_IS_NOT_APPROVED = 'پیش فاکتور مورد نظر تایید نشده است.';

    const AUTO_APPROVED_FAILED = 'تایید پیش فاکتور با مشکل مواجه شده است، لطفا با تیم پشتیبانی تماس بگیرید';

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_BAD_REQUEST;
    }

    public static function totalInstallmentsMismatch(): self
    {
        return new self(self::TOTAL_INSTALLMENTS_MISMATCH);
    }

    public static function totalPriceMismatch(): self
    {
        return new self(self::TOTAL_PRICE_MISMATCH);
    }

    public static function defaultGatewayNotFound(): self
    {
        return new self(self::DEFAULT_GATEWAY_NOT_FOUND);
    }

    public static function selectedEntityNotFound(): self
    {
        return new self(self::SELECTED_ENTITY_NOT_FOUND);
    }

    public static function selfInvoicing(): self
    {
        return new self(self::SELF_INVOICING);
    }

    public static function invalidMobile(): self
    {
        return new self(self::INVALID_MOBILE);
    }

    public static function existsDuplicatedEntity(): self
    {
        return new self(self::EXISTS_DUPLICATED_ENTITY);
    }

    public static function userHaveAlreadyEnrolled(HlmsCourse|Product|ProductItem $entity): self
    {
        return new self(
            sprintf(self::USER_HAVE_ALREADY_ENROLLED, ($entity->title ?? $entity->name_fa))
        );
    }

    public static function invalidProformaType(): self
    {
        return new self(self::INVALID_PROFORMA_TYPE);
    }

    public static function proformaAlreadyDetermineStatus(): self
    {
        return new self(self::PROFORMA_ALREADY_DETERMINE_STATUS);
    }

    public static function isNotApproved(): self
    {
        return new self(self::PROFORMA_IS_NOT_APPROVED);
    }

    public static function autoApprovedFailed(): self
    {
        return new self(self::AUTO_APPROVED_FAILED);
    }
}
