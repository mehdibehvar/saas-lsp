<?php

namespace App\Modules\BPM\Enums;

enum WorkflowStateEventSendTo: string
{
    case Creator = 'creator';
    case Owner = 'owner';

    public function toPersian(): string
    {
        return match($this){
            self::Creator => 'ایجاد کننده تسک',
            self::Owner => 'مسئول تسک',
        };
    }
}
