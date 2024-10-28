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
    'distribution_plan_request' => [
        'distribution_plan.required'                         => 'برنامه توزیع را تنظیم کنید',
        'distribution_plan.owner_selector.required'          => 'الگوریتم انتخاب دریافت کننده تسک را مشخص کنید',
        'distribution_plan.datetime_selector.required'       => 'الگوریتم انتخاب زمان توزیع را مشخص کنید',
        'distribution_plan.distribution_manager.exists'      => 'مسئول توزیع اشتباه انتخاب شده است',
        'owner_candidates.required'                          => 'دریافت کنندگان مجاز را مشخص کنید',
        'distribution_plan.redistribution_per_hour.required' => 'مقدار ارجاع به دیگری در صورت به تاخیر افتاده تسک را مشخص کنید',
        'distribution_plan.propagation_delay.required'       => 'مقدار تاخیر در توزیع تسک را مشخص کنید',
    ],
];
