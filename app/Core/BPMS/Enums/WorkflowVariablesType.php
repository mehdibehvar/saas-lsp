<?php

namespace App\Core\BPMS\Enums;

enum WorkflowVariablesType: string
{
    case Select = 'select';
    case Integer = 'integer';
    case String = 'string';
    case Float = 'float';
    case Boolean = 'boolean';
    case Textarea = 'textarea';
    case File = 'file';
    case Datetime = 'datetime';

    public function isSelect()
    {
        return $this == self::Select;
    }

    public function toPersian()
    {
        return match ($this) {
            self::String => 'متن',
            self::Textarea => 'متن طولانی',
            self::Select => 'سلکت باکس',
            self::Integer => 'عدد',
            self::Float => 'عدد اعشاری',
            self::Boolean => 'بولین',
            self::Datetime => 'تاریخ',
            self::File => 'فایل'
        };
    }
}
