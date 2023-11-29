<?php

namespace App\Core\BPMS\Enums;

enum WorkflowVariablesType: string
{
    case String = 'string';
    case Select = 'select';
    case Integer = 'integer';
    case Float = 'float';
    case Boolean = 'boolean';
    case Textarea = 'textarea';
    case File = 'file';
    case Datetime = 'datetime';
    case Email = 'email';
    case Mobile = 'mobile';
    case Url = 'url';

    public function isSelect()
    {
        return $this == self::Select;
    }

    public function toPersian()
    {
        return match ($this) {
            self::String => 'متن کوتاه',
            self::Textarea => 'متن بلند',
            self::Select => 'سلکت باکس',
            self::Integer => 'عدد',
            self::Float => 'عدد اعشاری',
            self::Boolean => 'بولین',
            self::Datetime => 'تاریخ',
            self::File => 'فایل',
            self::Email => 'ایمیل',
            self::Mobile => 'موبایل',
            self::Url => 'Url',
        };
    }

    public function getValidationRules()
    {
        return match ($this) {
            self::Select => 'custom',
            self::String, self::Textarea => 'string',
            self::Integer, self::Float => 'numeric',
            self::Boolean => 'in:0,1',
            self::Datetime => 'date',
            self::File => 'file|max:204800',
            self::Email => 'email',
            self::Mobile => 'mobile',
            self::Url => 'url',
        };
    }
}
