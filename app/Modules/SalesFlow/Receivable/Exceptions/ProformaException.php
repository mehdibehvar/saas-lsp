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

use App\Core\General\Contracts\Exceptions\BusinessException;

class ProformaException extends BusinessException
{
    private const TOTAL_INSTALLMENTS_MISMATCH = 'مجموع مبلغ اقساط با قیمت نهایی سبد مطابقت ندارد';

    private const DEFAULT_GATEWAY_NOT_FOUND = 'درگاه پرداختی برای ایجاد اقساط یافت نشد، لطفا از بخش درگاه ها یک درگاه پیش فرض اضافه کنید';

    private const SELECTED_ENTITY_NOT_FOUND = 'محصول انتخاب شده یافت نشد';

    private const SELF_INVOICING = 'شما نمی توانید برای خودتان پیش فاکتور صادر کنید.';

    public static function totalInstallmentsMismatch(): self
    {
        return new self(self::TOTAL_INSTALLMENTS_MISMATCH);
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
}
