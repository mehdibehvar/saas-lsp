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

namespace App\Core\Attachment\Enums;

enum AttachmentType: string
{
    case MAIN_VIDEO = 'main_video';
    case VOICE      = 'voice';
    case ATTACHMENT = 'attachment';
    case ANSWER     = 'answer';
    case THUMBNAIL  = 'thumbnail';
    case IMAGE      = 'image';
    case AUDIO      = 'audio';
    case VIDEO      = 'video';
    case GALLERY    = 'gallery';

    case CKEDITOR    = 'ckeditor';
    case BANNER      = 'banner';
    case ICON        = 'icon';

    public static function getTypeByName($name)
    {
        $name = strtoupper($name);

        foreach (self::cases() as $type) {
            if ($name === $type->name) {
                return $type->value;
            }
        }
    }

    public static function casesWithName(): array
    {
        return [
            'MainVideo'  => self::MAIN_VIDEO,
            'Voice'      => self::VOICE,
            'Attachment' => self::ATTACHMENT,
            'Answer'     => self::ANSWER,
            'Thumbnail'  => self::THUMBNAIL,
            'Image'      => self::IMAGE,
            'Audio'      => self::AUDIO,
            'Video'      => self::VIDEO,
            'Gallery'    => self::GALLERY,
            'Ckeditor'   => self::CKEDITOR,
        ];
    }

    public static function valueToEnglish(string $value): string
    {
        return match ($value) {
            self::MAIN_VIDEO->value => 'main_video',
            self::VOICE->value      => 'voice',
            self::ATTACHMENT->value => 'attachment',
            self::ANSWER->value     => 'answer',
            self::THUMBNAIL->value  => 'thumbnail',
            self::IMAGE->value      => 'image',
            self::AUDIO->value      => 'audio',
            self::VIDEO->value      => 'video',
            self::GALLERY->value    => 'gallery',
            self::CKEDITOR->value   => 'ckeditor',
        };
    }

    public static function caseWithPersianName(): array
    {
        return [
            'ویدیو اصلی' => self::MAIN_VIDEO,
            'فایل صوتی'  => self::VOICE,
            'پیوست'      => self::ATTACHMENT,
            'تصویر شاخص' => self::THUMBNAIL,
            'تصویر'      => self::IMAGE,
            'صوت'        => self::AUDIO,
            'ویدیو'      => self::VIDEO,
            'گالری'      => self::GALLERY,
            'توضیحات'   => self::CKEDITOR,
        ];
    }

    public function is(AttachmentType $type): bool
    {
        return $this === $type;
    }
}
