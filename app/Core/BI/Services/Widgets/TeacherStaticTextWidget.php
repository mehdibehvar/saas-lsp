<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Text;
use App\Core\BI\Services\Types\Structure;

class TeacherStaticTextWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('text', 'text');
    }

    public function text(): Text
    {
        return (new Text())
            ->add(
                'si-alert-circle-r',
                ColorEnum::Primary,
                'درآمد قابل برداشت شما در هفته اول هر ماه واریز میگردد',
            );
    }
}