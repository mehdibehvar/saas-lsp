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

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Transformers\BaseTransformer;
use App\Transformers\DurationTransformer;
use Illuminate\Http\Request;
use League\Fractal\Resource\Collection;

class LMSStatTransformer extends BaseTransformer
{
    public function __construct(
        Request $request,
        private DurationTransformer $durationTransformer
    ) {
        parent::__construct($request);
    }

    public function transformer($products, $items, $productDurations, $faculty, $usersCount, $studentsCount,$registeredStudentsCount): null|array|Collection
    {
        $data = [];

        foreach ($products as $product) {
            $chapterCount = $items->filter(
                static fn ($item) => \in_array($item->type, [ProductItemType::Chapter, ProductItemType::Heading], true) &&
                    $item->product_type === $product->type->value
            )->sum('count');

            $itemCount = $items->filter(
                static fn ($item) => ! \in_array($item->type, [ProductItemType::Chapter, ProductItemType::Heading], true) &&
                    $item->product_type === $product->type->value
            )->sum('count');

            $productDurationSum = $productDurations->filter(
                static fn ($item) => $item->type === $product->type
            )->sum('sum_duration');

            $teacherCount = $faculty->filter(
                static fn ($item) => FacultyType::Teacher === $item->type &&
                    $item->product_type === $product->type->value
            )->sum('count');

            $mentorCount = $faculty->filter(
                static fn ($item) => FacultyType::Mentor === $item->type &&
                    $item->product_type === $product->type->value
            )->sum('count');

            $data[str($product->type->name)->snake()->value()] = [
                'product_count' => $product->count,
                'chapter_count' => $chapterCount,
                'item_count' => $itemCount,
                'product_duration_sum' => $this->durationTransformer->transform($productDurationSum),
                'teacher_count' => $teacherCount,
                'mentor_count' => $mentorCount,
                'user_count' =>  $usersCount,
                'student_count'=> $studentsCount,
                'registered_studnet_count'=> $registeredStudentsCount,

            ];
        }

        $chapterCount = $items->filter(
            static fn ($item) => \in_array($item->type, [ProductItemType::Chapter, ProductItemType::Heading], true)
        )->sum('count');

        $itemCount = $items->filter(
            static fn ($item) => ! \in_array($item->type, [ProductItemType::Chapter, ProductItemType::Heading], true)
        )->sum('count');

        $productDurationSum = $productDurations->sum('sum_duration');

        $teacherCount = $faculty->filter(
            static fn ($item) => FacultyType::Teacher === $item->type
        )->sum('count');

        $mentorCount = $faculty->filter(
            static fn ($item) => FacultyType::Mentor === $item->type
        )->sum('count');

        $data['all'] = [
            'product_count' => $products->sum('count'),
            'chapter_count' => $chapterCount,
            'item_count' => $itemCount,
            'product_duration_sum' => $this->durationTransformer->transform($productDurationSum),
            'teacher_count' => $teacherCount,
            'mentor_count' => $mentorCount,
            'user_count' =>  $usersCount,
            'student_count'=> $studentsCount,
            'registered_studnet_count'=> $registeredStudentsCount,
        ];

        return parent::transform($data);
    }
}
