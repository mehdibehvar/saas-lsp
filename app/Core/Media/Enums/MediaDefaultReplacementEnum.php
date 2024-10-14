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

namespace App\Core\Media\Enums;

enum MediaDefaultReplacementEnum: string
{
    case IMAGE                   = 'image';
    case SHOP_PRODUCT_IMAGE      = 'shop_product_image';
    case VIDEO                   = 'video';
    case ICON                    = 'icon';
    case COMMUNITY_ICON          = 'community_icon';
    case ICON_SINGLE_COLOR       = 'icon_single_color';
    case ICON_MULTIPLE_COLOR     = 'icon_multiple_color';
    case COURSE_BANNER           = 'course_banner';
    case BANNER                  = 'banner';
    case LOGO                    = 'logo';
    case AVATAR                  = 'avatar';
    case TEACHER_AVATAR          = 'teacher_avatar';
    case WORKFLOW_CREATOR_AVATAR = 'workflow_avatar';
    case GALLERY                 = 'gallery';
    case ATTACHMENT              = 'attachment';
    case POST_THUMBNAIL          = 'post_thumbnail';
    case DEFAULT                 = 'default';

    public static function getValues(): array
    {
        return collect(self::cases())->map(static fn ($case) => $case->value)->toArray();
    }
}
