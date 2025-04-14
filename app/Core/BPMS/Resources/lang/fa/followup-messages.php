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

return [
    'coupon_followup_registered'        => 'کد تخفیف :label برای کاربر ثبت شد.',
    'created_task_manually'             => 'درخواست کاربر به صورت دستی از سورس :source توسط :creator ثبت شد.',
    'created_task_by_importer'          => 'درخواست کاربر با ایمپورت فایل اکسل توسط :creator ثبت شد.',
    'created_task_by_user'              => 'درخواست کاربر از طریق فرم درون سایت ثبت شد.',
    'created_task_for_sms_code'         => 'درخواست کاربر با ارسال کد :codeId به شماره :receptor ثبت شد.',
    'created_task_for_abandoned_cart'   => 'برای سبد رها شده کاربر، درخواست پیگیری توسط سیستم ثبت شد.',
    'automatic_created_task'            => 'درخواست ایجاد تسک بصورت خودکار ثبت شد.',
    'task_description'                  => 'این تسک در تاریخ :date توسط :creator بصورت دستی ایجاد شد.',
    'task_changes_followup_description' => 'این تسک توسط :editor در تاریخ :date بروزرسانی شد.',
    'duplicated_task'                   => ':user در فرم :form مجددا برای این تسک با اطلاعات زیر درخواست داده است.',
    'sms_code_task_description'         => 'این تسک در تاریخ :date به دلیل مطابقت پیدا کردن با اس ام اس کد :code بصورت خودکار توسط سیستم ثبت شد.',
    'task_delayed_refer_to_manager'     => 'این تسک به این دلیل که بیشتر از :hour ساعت عقب افتاده بود به مدیر فرایند ارجاع داده شد.',
    'coupon_followup_notice_message'    => ":full_name عزیز سلام \n کدتخفیف :label ویژه محصول :product برای شما صادر شد.",
    'retargeting_message'               => "به دلیل دریافت درخواست تکراری برای ثبت این تسک، فرآیند ریتارگت انجام شد. در نتیجه، وضعیت تسک از حالت قبلی به :state تغییر یافت.",
];
