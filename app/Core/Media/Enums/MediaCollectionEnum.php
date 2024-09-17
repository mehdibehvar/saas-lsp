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

enum MediaCollectionEnum: string
{
    case IMAGES              = 'images';
    case IMAGE               = 'image';
    case DESKTOP_IMAGE       = 'desktop_image';
    case MOBILE_IMAGE        = 'mobile_image';
    case LOGO                = 'logo';
    case BANNER              = 'banner';
    case AVATAR              = 'avatar';
    case VIDEOS              = 'videos';
    case VIDEO               = 'video';
    case GALLERY             = 'gallery';
    case DOCUMENTS           = 'documents';
    case DOCUMENT            = 'document';
    case ATTACHMENT          = 'attachment';
    case ATTACHMENTS         = 'attachments';
    case AUDIOS              = 'audios';
    case AUDIO               = 'audio';
    case ARCHIVES            = 'archives';
    case DEFAULT             = 'default';
    case MEDIA               = 'media';
    case SUPPORT             = 'support';
    case ICON                = 'icon';
    case ICON_MULTIPLE_COLOR = 'icon_multiple_color';
    case CKEDITOR            = 'ckeditor';
    public static function getValues(): array
    {
        return collect(self::cases())->map(static fn ($case) => $case->value)->toArray();
    }

    public static function getImageConversionableCollections(): array
    {
        return [
            self::IMAGES->value,
            self::IMAGE->value,
            self::LOGO->value,
            self::BANNER->value,
        ];
    }

    public static function getStreamableCollections(): array
    {
        return [
            self::VIDEO->value,
            self::VIDEOS->value
        ];
    }
}
