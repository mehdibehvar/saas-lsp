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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\HR\Shared\Repositories\EmployeeRepository;
use App\Modules\LMS\Product\Criterias\GroupByTypeAndCountCriteria;
use App\Modules\LMS\Product\Criterias\SumDurationCriteria;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\LMSStatTransformer;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Transformers\DurationTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LMSController extends BaseClientAPIController
{
    public function __construct(
        ProductRepository $productRepository,
        private ProductItemRepository $productItemRepository,
        private EmployeeRepository $employeeRepository,
        LMSStatTransformer $transformer,
        private DurationTransformer $durationTransformer,
    ) {
        parent::__construct($productRepository, $transformer);
    }

    public function stat(Request $request): JsonResponse
    {
        $products = $this->repository
            ->where('is_on_sale', true)
            ->pushCriteria(resolve(GroupByTypeAndCountCriteria::class))
            ->get();

        // TODO refactor this section. get data by product type
        $data = [];
        $sumProductCount = 0;
        $sumChapterCount = 0;
        $sumItemCount = 0;
        $sumProductDuration = 0;
        $sumTeacherCount = 0;
        $sumMentorCount = 0;
        foreach ($products as $product) {
            $sumProductCount += $product->count;
            $chapterCount = $this->getChapterCount();
            $sumChapterCount += $chapterCount;
            $itemCount = $this->getItemCount();
            $sumItemCount += $itemCount;
            $productDurationSum = $this->getProductDurationSum();
            $sumProductDuration += $productDurationSum;
            $teacherCount = $this->getTeacherCount();
            $sumTeacherCount += $teacherCount;
            $mentorCount = $this->getMentorCount();
            $sumMentorCount += $mentorCount;
            $data[str($product->type->name)->snake()->value()] = [
                'product_count' => $product->count,
                'chapter_count' => $chapterCount,
                'item_count' => $itemCount,
                'product_duration_sum' => $this->durationTransformer->transform($productDurationSum),
                'teacher_count' => $teacherCount,
                'mentor_count' => $mentorCount,
            ];
        }

        $data['all'] = [
            'product_count' => $sumProductCount,
            'chapter_count' => $sumChapterCount,
            'item_count' => $sumItemCount,
            'product_duration_sum' => $this->durationTransformer->transform($sumProductDuration),
            'teacher_count' => $sumTeacherCount,
            'mentor_count' => $sumTeacherCount,
        ];

        return $this->response->success($this->transformer->transform($data));
    }

    private function getChapterCount(): int
    {
        return $this->productItemRepository
            ->whereNot('published_at', null)
            ->where('parent_id', null)
            ->whereIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereHas('product', fn ($query) => $query->where('is_on_sale', true))
            ->count();
    }

    private function getItemCount(): int
    {
        return $this->productItemRepository
            ->newQuery()
            ->whereNot('published_at', null)
            ->whereNot('parent_id', null)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereHas('product', fn ($query) => $query->where('is_on_sale', true))
            ->count();
    }

    private function getProductDurationSum(): float
    {
        $products = $this->repository
            ->newQuery()
            ->where('is_on_sale', true)
            ->pushCriteria(resolve(SumDurationCriteria::class))
            ->first();

        return ceil((int) $products->sum_duration / 60);
    }

    private function getTeacherCount(): int
    {
        return $this->employeeRepository
            ->newQuery()
            ->where('position_id', 9)
            ->count();
    }

    private function getMentorCount(): int
    {
        return $this->employeeRepository
            ->newQuery()
            ->where('position_id', 11)
            ->count();
    }
}
