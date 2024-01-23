<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Enums\CardTypeEnum;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Card;
use App\Core\BI\Services\Types\Structure;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\Support\Entities\Topic;

class TeacherBoxesWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('card', 'card')
        ;
    }

    public function card(): Card
    {
        $productIds = $this->getProductIds();

        $productItemIds = $this->getProductItemIds($productIds);

        $studentCount = $this->getStudentCount($productIds);

        $sumDuration = $this->getProductItemsDuration($productIds);

        $topicCount = $this->getTopicCount($productItemIds);

        list($reviewCount, $rate) = $this->getReviewCountAndSum($productItemIds);

        $incomeTotal = $this->getIncomeTotal();

        return (new Card())
            ->addCard(
                \count($productIds) . ' دوره',
                [
                    $studentCount . ' دانشجو',
                ],
                ColorEnum::Primary,
                'si-video-queue-r'
            )
            ->addCard(
                \count($productItemIds) . ' جلسه ضبط شده',
                [
                    floor($sumDuration) . ' ساعت دیده شده',
                ],
                ColorEnum::Success,
                'si-record',
            )
            ->addCard(
                "{$reviewCount} فیدبک، {$topicCount} تاپیک",
                [
                    $rate,
                ],
                ColorEnum::Warning,
                'si-comments-r',
                CardTypeEnum::Rate
            )
            ->addCard(
                summary_nice_price($incomeTotal) . ' درآمد کل',
                [
                    'پرداختی‌ها کسر نشده است',
                ],
                ColorEnum::Danger,
                'si-cash-r'
            )
        ;
    }

    private function getProductIds(): array
    {
        return Product::query()
            ->whereHas('userFaculty',
                fn ($query) => $query->where('user_id', $this->user->id)
                    ->where('lms_product_faculty.type', FacultyType::Teacher)
            )
            ->get(['id'])
            ->pluck('id')
            ->toArray()
        ;
    }

    private function getProductItemIds(array $productIds): array
    {
        return ProductItem::query()
            ->whereIn('product_id', $productIds)
            ->where('type', ProductItemType::Video)
            ->get(['id'])
            ->pluck('id')
            ->toArray()
        ;
    }

    private function getStudentCount(array $productIds): int
    {
        return Enrollment::query()
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_id', $productIds)
            ->count()
        ;
    }

    private function getProductItemsDuration(array $productIds)
    {
        $selector             = "(SUM(JSON_EXTRACT(lms_product_items.payload,'$.attachment_duration_sum'))/60/60)";
        $productItemsDuration = EnrollmentLog::query()
            ->selectRaw("{$selector} AS total_duration_hours")
            ->join(
                'lms_product_items',
                'lms_product_items.id',
                '=',
                'lms_enrollment_logs.product_item_id'
            )
            ->where('lms_product_items.type', ProductItemType::Video->value)
            ->whereIn('lms_product_items.product_id', $productIds)
            ->whereNotNull('lms_enrollment_logs.completed_at')
            ->first()
        ;

        return $productItemsDuration->total_duration_hours ?? 0;
    }

    private function getTopicCount(array $productItemIds): int
    {
        return Topic::query()
            ->where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $productItemIds)
            ->count()
        ;
    }

    private function getReviewCountAndSum(array $productItemIds): array
    {
        $review = Review::query()
            ->selectRaw('SUM(rate) as sum_rate, COUNT(id) as total_count')
            ->where('entity_type', ReviewType::ItemReview->getMorphClass())
            ->whereIn('entity_id', $productItemIds)
            ->first()
        ;

        $reviewCount   = $review->total_count ?? 0;
        $reviewSumRate = $review->sum_rate;

        $rate = $reviewCount > 0 ? round($reviewSumRate / $reviewCount, 1) : 0;

        return [$reviewCount, $rate];
    }

    private function getIncomeTotal(): int
    {
        return (int)AccountingRecord::query()
            ->where('entity_type', 'users')
            ->where('entity_id', $this->user->id)
            ->where('account_id', 30)
            ->sum('creditor_amount');
    }
}
