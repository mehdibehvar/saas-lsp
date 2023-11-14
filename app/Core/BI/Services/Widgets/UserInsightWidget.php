<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\CardType;
use App\Core\BI\Services\Types\StructureType;
use App\Core\Comment\Entities\Comment;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\Support\Entities\Topic;

class UserInsightWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): StructureType
    {
        return (new StructureType($this))
            ->make('card', 'card');
    }

    public function card(): CardType
    {
        $user = UserService::user();
        $enrollmentCount = Enrollment::query()
            ->where('user_id', '=', $user->id)
            ->count();
        $topicCount = Topic::query()
            ->where('creator_id', '=', $user->id)
            ->count();
        $commentCount = Comment::query()
            ->where('author_id', '=', $user->id)
            ->count();
        $joinedDayCount = now()->diffInDays($user->created_at);

        return (new CardType())
            ->addCard(
                "$enrollmentCount دوره",
                ['ثبت نام شده'],
                ColorEnum::Primary,
                'si-video-queue'
            )
            ->addCard(
                "$topicCount سوال",
                ['پرسیده شده'],
                ColorEnum::Warning,
                'si-comment-2-question',
                overlay: 'فعالیت بیشتر شما در بخش پرسش و پاسخ و تعامل بیشتر با منتورها و دانشجویان دوره، به روند یادگیری شما کمک ویژه می کند.'
            )
            ->addCard(
                "$commentCount نظر",
                ['مطرح‌شده'],
                ColorEnum::Success,
                'si-comment-2-text',
                overlay: 'حتما بعد از مشاهده جلسات دوره نظر خودتون رو در مورد اون جلسه با بقیه به اشتراک بگذارید'
            )
            ->addCard(
                "$joinedDayCount روز",
                ['همراهی با ما'],
                ColorEnum::Danger,
                'si-heart',
                overlay: "$joinedDayCount روز پیش شما به جمع ما پیوستید، از همراهی تون متشکریم"
            );
    }
}