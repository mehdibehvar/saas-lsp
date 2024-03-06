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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Faculty\Repositories\ProductFacultyRepository;
use App\Modules\LMS\Product\Criterias\GroupByTypeAndCountCriteria;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\LMSStatTransformer;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Core\User\Repositories\UserRepository;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LMSController extends BaseClientAPIController
{
    public function __construct(
        ProductRepository $productRepository,
        private ProductItemRepository $productItemRepository,
        private ProductFacultyRepository $productFacultyRepository,
        private UserRepository $userRepository,
        private EnrollmentRepository $enrollmentRepository,
        LMSStatTransformer $transformer,
    ) {
        parent::__construct($productRepository, $transformer);
    }

    public function stat(Request $request): JsonResponse
    {
        $products = $this->repository
            ->where('is_on_sale', true)
            ->pushCriteria(resolve(GroupByTypeAndCountCriteria::class))
            ->get()
        ;

        $productTypes = $products->pluck('type')->toArray();

        $items = $this->productItemRepository->getItemCountByProductTypes($productTypes);

        $productDurations = $this->repository->getProductDurationSumByProductTypes($productTypes);

        $faculty = $this->productFacultyRepository->getFacultyCountByProductTypes($productTypes);

        $usersCount = $this->userRepository->count();
        $studentsCount = $this->enrollmentRepository->count();
        $registeredStudentsCount = $this->enrollmentRepository->distinct()->count('user_id');

        return $this->response->success($this->transformer->transformer($products, $items, $productDurations, $faculty, $usersCount, $studentsCount,$registeredStudentsCount));
    }
}
