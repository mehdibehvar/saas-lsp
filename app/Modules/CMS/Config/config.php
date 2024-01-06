<?php

return [
    'name' => 'CMS',
    'name_fa' => 'مدیریت محتوا',
    'cms-post-route' => 'blog/{slug}/', // single post,
    'cms-index-route' => 'blog', // single post,
    'hook-landing-fields' => [
        'fullname' => [
            'default_value' => "label:نام,type:text",
            'label' => 'نام',
            'checked' => true,
        ],
        'mobile' => [
            'default_value' => "label:شماره تلفن همراه,type:text",
            'label' => 'موبایل',
            'checked' => true,
        ],
        'email' => [
            'default_value' => "label:ایمیل,type:text",
            'label' => 'ایمیل',
            'checked' => true,
        ],
    ],
    'allowed-hook-export-extensions' => [
        'xlsx',
    ],
    'default-hook-export-extensions' => 'xlsx',
];
