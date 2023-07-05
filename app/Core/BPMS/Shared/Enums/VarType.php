<?php

namespace App\Core\BPMS\Shared\Enums;

enum VarType: string
{
    case Int = 'int';
    case Float = 'float';
    case String = 'string';
    case Datetime = 'datetime';
    case Boolean = 'boolean';

    public function toHtmlInputType(): string
    {
        return match ($this) {
            VarType::Int, VarType::Float => 'numeric',
            VarType::String, VarType::Datetime => 'text',
            VarType::Boolean => 'boolean',
        };
    }
}
