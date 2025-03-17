<?php

declare(strict_types=1);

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

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Card;
use App\Core\BI\Services\Types\Structure;
use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Faculty\Entities\ProductFaculty;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductType;

class EducationBoxesWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('card', 'card');
    }

    public function card(): Card
    {
        [$lmsProductTotalCount, $lmsProductEventCount, $lmsProductCourseCount] = $this->lmsProductCount();
        [$enrollmentTotalCount, $enrollmentPaidCount, $enrollmentFreeCount] = $this->enrollmentCount();
        [$facultyTotalCount, $facultyTeacherCount, $facultyMentorCount] = $this->facultyCount();
        [$inactivePercent, $canceledPercent] = $this->kpiCount();

        return (new Card())
            ->addCard(
                number_format($lmsProductTotalCount).' محصول آموزشی',
                [
                    number_format($lmsProductCourseCount).' دوره',
                    number_format($lmsProductEventCount).' ایونت',
                ],
                ColorEnum::Primary,
                'si-video-queue'
            )
            ->addCard(
                number_format($enrollmentTotalCount).' دانشپذیر',
                [
                    number_format($enrollmentPaidCount).' پرداختی',
                    number_format($enrollmentFreeCount).' رایگان',
                ],
                ColorEnum::Warning,
                'si-user-alert',

            )
            ->addCard(
                number_format($facultyTotalCount).' هیئت عملی',
                [
                    number_format($facultyTeacherCount).' مدرس',
                    number_format($facultyMentorCount).' منتور',
                ],
                ColorEnum::Success,
                'si-user-check'
            )
            ->addCard(
                'شاخص‌ها',
                [
                    "$canceledPercent% انصراف",
                    "$inactivePercent% غیرفعال",
                ],
                ColorEnum::Danger,
                'si-checkbox-square'
            );
    }

    private function lmsProductCount(): array
    {
        $groups = Product::query()
            ->selectRaw('type, COUNT(id) as count')
            ->groupBy('type')
            ->get();

        $totalCount = $groups->sum('count');
        $eventCount = $groups->whereIn('type', [
            ProductType::Webinar,
            ProductType::Conference
        ])->sum('count');
        $courseCount = $groups->whereIn('type', [
            ProductType::Online,
            ProductType::Offline,
            ProductType::Onsite,
            ProductType::Roadmap
        ])->sum('count');

        return [$totalCount, $eventCount, $courseCount];
    }

    private function enrollmentCount(): array
    {
        $result = Enrollment::query()
            ->leftJoin('lms_products', function ($join) {
                $join->on('lms_products.id', '=', 'lms_enrollments.entity_id')
                    ->where('lms_enrollments.entity_type', '=', 'lms_products');
            })
            ->selectRaw("
                SUM(CASE WHEN lms_products.price > 0 THEN 1 ELSE 0 END) AS paid_courses_count,
                SUM(CASE WHEN lms_products.price = 0 THEN 1 ELSE 0 END) AS free_courses_count
            ")
            ->first();

        return [
            (int) $result->paid_courses_count + (int) $result->free_courses_count,
            (int) $result->paid_courses_count,
            (int) $result->free_courses_count,
        ];
    }

    private function facultyCount(): array
    {
        $facultyCounts = ProductFaculty::query()
            ->selectRaw('type, COUNT(DISTINCT user_id) as count')
            ->groupBy('type')
            ->get();

        $teacherCount = $facultyCounts->where('type', FacultyType::Teacher)->first()->count ?? 0;
        $mentorCount = $facultyCounts->where('type', FacultyType::Mentor)->first()->count ?? 0;

        return [
            $teacherCount + $mentorCount,
            $teacherCount,
            $mentorCount
        ];
    }

    private function kpiCount(): array
    {
        $result = Enrollment::query()
            ->leftJoin('lms_products', function ($join) {
                $join->on('lms_products.id', '=', 'lms_enrollments.entity_id')
                    ->where('lms_enrollments.entity_type', '=', 'lms_products');
            })
            ->selectRaw("
                COUNT(*) AS total_enrollments,
                SUM(CASE WHEN lms_enrollments.is_active = 0 THEN 1 ELSE 0 END) AS inactive_count,
                SUM(CASE WHEN lms_enrollments.refunded_at IS NOT NULL THEN 1 ELSE 0 END) AS canceled_count
            ")
            ->where('lms_products.price', '>', 0)
            ->first();

        return [
            PercentageCalculation::part($result->inactive_count)->whole($result->total_enrollments)->calculate(),
            PercentageCalculation::part($result->canceled_count)->whole($result->total_enrollments)->calculate(),
        ];
    }
}
