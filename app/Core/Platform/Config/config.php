<?php

return [
    'name'                                 => 'Platform',
    'available_user_login_fields'          => [
        'mobile'        => 'شماره موبایل',
        'email'         => 'ایمیل',
        'username'      => 'نام کاربری',
        'national_code' => 'کد ملی',
    ],
    'default_user_login_fields'            => [
        'mobile',
    ],
    'available_registration_fields'        => [
        'display_name'  => 'نام و نام خانوادگی',
        'email'         => 'ایمیل',
        'mobile'        => 'شماره موبایل',
        'username'      => 'نام کاربری',
        'national_code' => 'کد ملی',
        'gender'        => 'جنسیت',
        'password'      => 'رمز عبور',
        'city'          => 'شهر',
        'avatar'        => 'تصویر پروفایل',
        'birth_date'    => 'تاریخ تولد',
    ],
    'default_registration_fields'          => [
        'mobile',
        'password',
        'display_name'
    ],
    'default_required_registration_fields' => [
        'mobile',
        'password',
        'display_name'
    ],
    'available_verification_fields'        => [
        'national_code' => 'کد ملی',
        'username'      => 'نام کاربری',
        'email'         => 'ایمیل',
        'mobile'        => 'شماره موبایل',
    ],
    'default_verification_fields'          => [
        'mobile',
        'password',
    ],
];
