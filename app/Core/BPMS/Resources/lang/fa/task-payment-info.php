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
    'multiple_tasks_description'                 => 'این تسک بعد از خرید کاربر به این دلیل که چند تسک تکراری مشابه این تسک وجود داشت در دست بررسی قرار گرفت.',
    'single_task_no_followup_description'        => 'با توجه به اینکه در زمان خرید کاربر، برای تسک هیچ پیگیری ثبت نشده بود تسک به سیستم ارجاع داده شد.',
    'single_task_final_failed_description'       => 'با توجه به اینکه تسک در زمان خرید کاربر، در وضعیت پایانی ناموفق/بسته بود تسک به سیستم ارجاع داده شد.',
    'single_task_multiple_employees_description' => 'این تسک بعد از خرید کاربر به این دلیل که بیش از یک کارمند تسک را پیگیری کرده بودند، در دست بررسی قرار گرفت.',
    'task_success_description'                   => 'با توجه به خرید دوره توسط کاربر وضعیت این تسک به پایانی موفق تغییر پیدا کرد.',
    'duplicate_task_deleted_description'         => 'یک تسک با مشخصات زیر بعد از خرید کاربر به دلیل تکراری بودن حذف شد.',
    'refer_under_review_task_to_manager'         => 'این تسک برای بررسی عامل موفق به :owner ارجاع داده شد.',
    'error_no_final_success_state'               => 'Workflow :workflow does not have a final success state.',
];
