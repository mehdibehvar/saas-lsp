<?php

namespace App\Core\General\Services\Darbaan\Exceptions\Business;
use RuntimeException;

class CouldNotAccessProductItem extends RuntimeException
{
    public static function causeOfNoEnrollment():CouldNotAccessProductItem
    {
        return new CouldNotAccessProductItem('برای دسترسی به این بخش باید اشتراک داشته باشید');
    }

    public static function causeOfOutOfDemoItems():CouldNotAccessProductItem
    {
        return new CouldNotAccessProductItem('با ثبت نام دمو نمی توانید این بخش را مشاهده نمایید');

    }

    public static function causeOfOutOfAccessPercent():CouldNotAccessProductItem
    {
        return new CouldNotAccessProductItem('به این بخش دسترسی ندارید');
    }

    public static function causeOfOutOfAccessPercentBecauseOfInstallments():CouldNotAccessProductItem
    {
        return new CouldNotAccessProductItem('برای دسترسی به ادامه دوره باید قسط بعدی خود را پرداخت نمایید.
        <br>از منوی <a href="https://7learn.com/app/my-invoices">فاکتورهای مالی</a> می توانید اقساط خود را مشاهده و پرداخت نمایید.<br><br>');
    }

    public static function causeOfEnrollmentIsExpired():CouldNotAccessProductItem
    {
        return new CouldNotAccessProductItem('اشتراک شما برای دسترسی به این بخش منقضی شده است');

    }

    public static function causeOfEnrollmentIsNotActive():CouldNotAccessProductItem
    {
        return new CouldNotAccessProductItem('اشتراک شما در این دوره غیرفعال است.<br>در صورت نیاز با پشتیبانی تماس بگیرید.');

    }

    public static function causeOfProductDoesNotHaveAnyItem():CouldNotAccessProductItem
    {
        return new CouldNotAccessProductItem('این دوره هنوز محتوای منتشر شده ندارد');
    }
}
