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
}
