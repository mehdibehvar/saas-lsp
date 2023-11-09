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

    // new
//    case Email = 'email';
//    case Mobile = 'mobile';
//    case Url = 'url';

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
            self::File => 'فایل'
        };
    }
}
