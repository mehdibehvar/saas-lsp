<?php

namespace App\Core\BPMS\Shared\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum WorkflowType: string
{
    use EnumHasPersianListTrait;

    case Crm = 'crm';
    case Sale = 'sale';
    case Task = 'task';
    case Project = 'project';
    case Request = 'request';

    public function toPersian(): string
    {
        return match($this){
            self::Crm => 'crm',
            self::Sale => 'فروش',
            self::Task => 'تسک',
            self::Project => 'پروژه',
            self::Request => 'درخواست',
        };
    }
}
