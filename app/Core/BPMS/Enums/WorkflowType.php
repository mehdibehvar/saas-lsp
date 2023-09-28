<?php

namespace App\Core\BPMS\Enums;

enum WorkflowType: string
{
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
