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
    'task_data_duplicated'           => 'درخواست شما پیش از این ثبت شده است',
    'workflow_toggle_default_failed' => 'این ورکفلو هم اکنون ورکفلو پیشفرض در تایپ :type می باشد',
    'try_again'                      => 'مشکلی رخ داده است، لطفا مجددا تلاش کنید',
    'invalid_record_excel'           => 'رکورد شماره :number حاوی اطلاعات نادرست می باشد.',
    'owner_conflict'                 => 'تسک های این کاربر متعلق به :owner است و نمی تواند توسط :invalid_owner پیگیری شود، لطفا مسئول پیگیری را :owner انتخاب کنید و تسک را برای ایشان ارسال نمایید',
    'top_owner_conflict'             => ':topOwner بیشترین پیگیری را برای این کاربر داشته است، شما نمی توانید :selectedOwner را به عنوان مسئول پیگیری این کاربر انتخاب کنید',
    'first_owner_conflict'           => ':firstOwner اولین پیگیری کننده این کاربر بوده است، شما نمی توانید :selectedOwner را به عنوان مسئول پیگیری این کاربر انتخاب کنید',
    'cannot_change_follower'         => 'شما مجاز به تغییر پیگیری کننده این تسک نیستید',
    'cannot_change_state'            => 'شما مجاز به تغییر وضعیت این تسک نیستید',
    'cannot_change_next_followup_date'=> 'شما مجاز به تغییر زمان پیگیری این تسک نیستید',
    'cannot_change_priority'         => 'شما مجاز به تغییر اولویت این تسک نیستید',
    'cannot_manage_task'             => 'شما مجاز به ویرایش و یا حذف این تسک نیستید',
    'invalid_selected_owner'         => 'پیگیری کننده انتخاب شده مجاز نمی باشد',
    'mismatched_with_dedicated_owners' => ':selected_owner جزء پیگیری کنندگان اختصاصی محصول :product نمی باشد.',
];
