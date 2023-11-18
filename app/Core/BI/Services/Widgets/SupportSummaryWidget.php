<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Types\ListType;
use App\Core\BI\Services\Types\StructureType;

class SupportSummaryWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): StructureType
    {
        return (new StructureType($this))
            ->make('list', 'list', 'آخرین تیکت‌های من')
            ->make('list', 'list1', 'سوالات دوره‌های من')
            ->make('list', 'list2', 'نظرات');
    }

    public function list(): ListType
    {
        $listType = (new ListType());
        return $listType
            ->makeRow(
                $listType->makeImageColumn('https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&d=mp&r=g', 'this is alt'),
                $listType->makeTextColumn('خدای پلتفرم'),
                $listType->makeTitleSubtitleColumn('دوره', 'متخصص js'),
            )
            ->makeRow(
                $listType->makeImageColumn('https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&d=mp&r=g', 'this is alt'),
                $listType->makeTextColumn('خدای پلتفرم'),
                $listType->makeTitleSubtitleColumn('دوره', 'متخصص js'),
            );
    }

    public function list1(): ListType
    {
        $listType = (new ListType());
        return $listType
            ->makeRow(
                $listType->makeTextColumn('خدای پلتفرم'),
                $listType->makeTitleSubtitleColumn('دوره', 'متخصص js'),
                $listType->makeTitleSubtitleColumn('جلسه', 'مقدمات جاوا اسکریپت'),
                $listType->makeIconColumn('si-emotion-neutral')
            )
            ->makeRow(
                $listType->makeTextColumn('خدای پلتفرم'),
                $listType->makeTitleSubtitleColumn('دوره', 'متخصص js'),
                $listType->makeTitleSubtitleColumn('جلسه', 'مقدمات جاوا اسکریپت'),
                $listType->makeIconColumn('si-emotion-neutral')
            );
    }

    public function list2(): ListType
    {
        $listType = (new ListType());
        return $listType
            ->makeRow(
                $listType->makeImageColumn('https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&d=mp&r=g', 'this is alt'),
                $listType->makeTextColumn('خدای پلتفرم'),
                $listType->makeTitleSubtitleColumn('دوره', 'متخصص js'),
                $listType->makeTitleSubtitleColumn('جلسه', 'مقدمات جاوا اسکریپت'),
                $listType->makeIconColumn('si-emotion-neutral')
            )
            ->makeRow(
                $listType->makeImageColumn('https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&d=mp&r=g', 'this is alt'),
                $listType->makeTextColumn('خدای پلتفرم'),
                $listType->makeTitleSubtitleColumn('دوره', 'متخصص js'),
                $listType->makeTitleSubtitleColumn('جلسه', 'مقدمات جاوا اسکریپت'),
                $listType->makeIconColumn('si-emotion-neutral')
            );
    }
}