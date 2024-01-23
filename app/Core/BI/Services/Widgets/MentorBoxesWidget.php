<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Enums\CardTypeEnum;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Card;
use App\Core\BI\Services\Types\Structure;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Support\Facades\DB;

class MentorBoxesWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('card', 'card');
    }

    public function card(): Card
    {
        $productIds = $this->getProductIds();

        $productCount = count($productIds);

        $replyCount = $this->getReplyCount();

        $topicCount = $this->getTopicCount();

        $topicResolvedCount = $this->getTopicSolvedCount();

        $topicClosedCount = $this->getTopicClosedCount();

        return (new Card())
            ->addCard(
                $this->user->full_name,
                [
                    "منتور {$productCount} دوره"
                ],
                ColorEnum::Primary,
                'si-user-arrow-bottom-r'
            )
            ->addCard(
                "{$replyCount} پاسخ",
                [
                    "برای {$topicCount} تاپیک"
                ],
                ColorEnum::Success,
                'si-comments-2-r',
            )
            ->addCard(
                "{$topicResolvedCount} تاپیک حل شده",
                [
                    "{$topicClosedCount} تاپیک بسته شده"
                ],
                ColorEnum::Warning,
                'si-comments-r'
            )
            ->addCard(
                '',
                [
                    ['title' => 'xp', 'value' => '-'],
                    ['title' => 'ip', 'value' => '-'],
                    ['title' => 'lp', 'value' => '-'],
                ],
                ColorEnum::Danger,
                'si-user-arrow-bottom-r',
                CardTypeEnum::Score
            );
    }

    private function getProductIds(): array
    {
        return Product::query()
            ->whereHas('userFaculty',
                fn ($query) => $query->where('user_id', $this->user->id)
                    ->where('lms_product_faculty.type', FacultyType::Mentor)
            )
            ->get(['id'])
            ->pluck('id')
            ->toArray();
    }

    private function getReplyCount(): int
    {
        return Reply::query()
            ->where('replier_id', $this->user->id)
            ->count();
    }

    private function getTopicCount(): int
    {
        return Reply::query()
            ->where('replier_id', $this->user->id)
            ->count(DB::raw('DISTINCT topic_id'));
    }

    private function getTopicSolvedCount(): int
    {
        return Topic::query()
            ->where('resolved_by', $this->user->id)
            ->count();
    }

    private function getTopicClosedCount(): int
    {
        return Topic::query()
            ->where('closed_by', $this->user->id)
            ->count();
    }
}