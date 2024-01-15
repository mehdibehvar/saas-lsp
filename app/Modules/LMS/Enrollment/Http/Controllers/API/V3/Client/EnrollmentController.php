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

namespace App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client;

use App\Core\User\Facades\UserService;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Enrollment\Criterias\UserActiveEnrollmentCriteria;
use App\Modules\LMS\Enrollment\Http\Requests\V3\Client\EnrollmentIndexRequest;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends BaseClientAPIController
{
    public function __construct(EnrollmentRepository $repository, EnrollmentTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $request = app(EnrollmentIndexRequest::class);

        $this->repository->withCount('entity.publishedItemsExceptChapterAndHeading')
            ->pushCriteria(resolve(UserActiveEnrollmentCriteria::class, [
                'userId' => UserService::userId(),
            ]))->where('entity_type', $request->type)
        ;

        return parent::index($request);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $this->repository->withCount('entity.publishedItemsExceptChapterAndHeading')
            ->pushCriteria(resolve(UserActiveEnrollmentCriteria::class, [
                'userId' => UserService::userId(),
            ]))
        ;

        return parent::show($id, $request);
    }
}
