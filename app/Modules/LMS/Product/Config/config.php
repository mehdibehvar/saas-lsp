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

use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Enums\MimeTypeEnum;

return [
    'videos_feedbacks_emojis' => [
        1 => [
            'icon_url' => MediaDefaultsEnum::ICON_ANGRY,
            'title'    => 'خیلی بد بود',
            'message'  => '',
            'value'    => 1,
        ],
        2 => [
            'icon_url' => MediaDefaultsEnum::ICON_BAD,
            'title'    => 'بد بود',
            'message'  => '',
            'value'    => 2,
        ],
        3 => [
            'icon_url' => MediaDefaultsEnum::ICON_MEH,
            'title'    => 'نسبتا خوب بود',
            'message'  => '',
            'value'    => 3,
        ],
        4 => [
            'icon_url' => MediaDefaultsEnum::ICON_SMILE,
            'title'    => 'خوب بود',
            'message'  => '',
            'value'    => 4,
        ],
        5 => [
            'icon_url' => MediaDefaultsEnum::ICON_HEARTS,
            'title'    => 'عالی بود',
            'message'  => '',
            'value'    => 5,
        ],
    ],
    'default_product_sale_days'        => 14,
    'default_product_color'            => 'var(--primary)',
    'default_product_banner_url'       => MediaDefaultsEnum::IMAGE1280x720->value,
    'default_product_banner_url_class' => 'theme',

    'certification_template' => [
        'image' => [
            'size'       => env('CERTIFICATION_TEMPLATE_IMAGE_SIZE_IN_MB', 5) * 1024 * 1024,
            'mime_types' => env('CERTIFICATION_TEMPLATE_IMAGE_MIME_TYPES', MimeTypeEnum::IMAGE_JPEG->value . ',' . MimeTypeEnum::IMAGE_JPG->value . ',' . MimeTypeEnum::IMAGE_PNG->value),
        ],
    ],
];
