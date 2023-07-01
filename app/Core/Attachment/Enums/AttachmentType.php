<?php

namespace App\Core\Attachment\Enums;

enum AttachmentType: int
{
    case MAIN_VIDEO = 1;
    case VOICE = 2;
    case ATTACHMENT = 3;
    case ANSWER = 4;
    case THUMBNAIL = 5;
    case IMAGE = 6;
    case AUDIO = 7;
    case VIDEO = 8;

    public static function getTypeByName($name)
    {
        $name = strtoupper($name);

        foreach (self::cases() as $type) {
            if ($name == $type->name) {
                return $type->value;
            }
        }
    }

    public static function casesWithName(): array
    {
        return [
            'MainVideo' => self::MAIN_VIDEO,
            'Voice' => self::VOICE,
            'Attachment' => self::ATTACHMENT,
            'Answer' => self::ANSWER,
            'Thumbnail' => self::THUMBNAIL,
            'Image' => self::IMAGE,
            'Audio' => self::AUDIO,
            'Video' => self::VIDEO,
        ];
    }

    public static function valueToEnglish(int $value): string
    {
        return match ($value) {
            self::MAIN_VIDEO->value => 'main_video',
            self::VOICE->value => 'voice',
            self::ATTACHMENT->value => 'attachment',
            self::ANSWER->value => 'answer',
            self::THUMBNAIL->value => 'thumbnail',
            self::IMAGE->value => 'image',
            self::AUDIO->value => 'audio',
            self::VIDEO->value => 'video',
        };
    }

    public static function caseWithPersianName(): array
    {
        return [
            'ویدیو اصلی' => self::MAIN_VIDEO,
            'فایل صوتی' => self::VOICE,
            'پیوست' => self::ATTACHMENT,
            'تصویر شاخص' => self::THUMBNAIL,
            'تصویر' => self::IMAGE,
            'صوت' => self::AUDIO,
            'ویدیو' => self::VIDEO,
        ];
    }

    public function is(AttachmentType $type): bool
    {
        return $this === $type;
    }
}
