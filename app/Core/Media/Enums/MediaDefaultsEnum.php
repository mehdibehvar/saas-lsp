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

use Illuminate\Support\Facades\Vite;

enum MediaDefaultsEnum: string
{
    case IMAGE1280x720 = 'resources/assets/img/defaults/default-rectangle.png';
    case IMAGE512x512  = 'resources/assets/img/defaults/default-square.png';

    case COMMUNITY    = 'resources/assets/img/defaults/community.png';
    case LMS_PRODUCT  = 'resources/assets/img/defaults/lms-product.png';
    case LMS_ITEM     = 'resources/assets/img/defaults/lms-item.png';
    case LOGO         = 'resources/assets/img/defaults/logo.png';
    case LOGO_TYPE    = 'resources/assets/img/defaults/logotype.png';
    case POST         = 'resources/assets/img/defaults/post.png';
    case SHOP_PRODUCT = 'resources/assets/img/defaults/shop-product.png';
    case USER         = 'resources/assets/img/defaults/user.png';
    case WORKFLOW     = 'resources/assets/img/defaults/workflow.png';
    case VIDEO_COVER  = 'resources/assets/img/defaults/video-cover.png';

    case OS_WINDOW  = 'resources/assets/img/defaults/windows.png';
    case OS_LINUX   = 'resources/assets/img/defaults/os/linux.png';
    case OS_MACOS   = 'resources/assets/img/defaults/os/mac.png';
    case OS_CHROME  = 'resources/assets/img/defaults/os/chrome.png';
    case OS_ANDROID = 'resources/assets/img/defaults/os/android.png';
    case OS_IOS     = 'resources/assets/img/defaults/os/ios.png';
    case OS_UNKNOWN = 'resources/assets/img/defaults/os/unknown.png';

    case PDF = 'resources/assets/img/defaults/pdf.webp';
    case ZIP = 'resources/assets/img/defaults/zip.png';
    case RAR = 'resources/assets/img/defaults/rar.png';
    case MP3 = 'resources/assets/img/defaults/mp3.webp';
    case MP4 = 'resources/assets/img/defaults/mp4.png';

    case ICON_SMILE  = 'resources/assets/img/defaults/face/smile.svg';
    case ICON_ANGRY  = 'resources/assets/img/defaults/face/angry.svg';
    case ICON_BAD    = 'resources/assets/img/defaults/face/bad.svg';
    case ICON_MEH    = 'resources/assets/img/defaults/face/meh.svg';
    case ICON_HEARTS = 'resources/assets/img/defaults/face/hearts.svg';

    public function getViteUrl(): string
    {
        return Vite::asset($this->value);
    }

    /**
     * Get the enum case from a file extension.
     *
     * @param string $extension The file extension (case insensitive)
     *
     * @return self The corresponding enum case or IMAGE512x512 as default
     */
    public static function fromExtension(string $extension): self
    {
        $extension = strtoupper($extension);

        return match ($extension) {
            'PDF'   => self::PDF,
            'ZIP'   => self::ZIP,
            'RAR'   => self::RAR,
            'MP3'   => self::MP3,
            'MP4'   => self::MP4,
            default => self::IMAGE512x512,
        };
    }
}
