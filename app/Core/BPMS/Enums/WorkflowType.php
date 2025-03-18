<?php

namespace App\Core\BPMS\Enums;

enum WorkflowType: string
{
    case SALES = 'sales';
    case REQUEST = 'request';
    case CARE = 'care';
    case GENERAL = 'general';

    public function toPersian(): string
    {
        return match($this){
            self::SALES => 'فروش',
            self::REQUEST => 'درخواست',
            self::CARE => 'مراقبت از مشتری',
            self::GENERAL => 'عمومی',
        };
    }
}
