<?php

namespace App\Core\Attachment\Enums;

enum AttachmentType: int
{
    case MAIN_VIDEO = 1;
    case VOICE = 2;
    case ATTACHMENT = 3;
    case ANSWER = 4;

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
        ];
    }

    public static function valueToEnglish(int $value): string
    {
        return match ($value){
            self::MAIN_VIDEO->value => 'main_video',
            self::VOICE->value => 'voice',
            self::ATTACHMENT->value => 'attachment',
            self::ANSWER->value => 'answer',
        };
    }

    public static function caseWithPersianName(): array
    {
        return [
            'ویدیو اصلی' => self::MAIN_VIDEO,
            'فایل صوتی' => self::VOICE,
            'پیوست' => self::ATTACHMENT,
            'پاسخ تمرین' => self::ANSWER,
        ];
    }
    public function is(AttachmentType $type):bool
    {
        return $this === $type;
    }
}
