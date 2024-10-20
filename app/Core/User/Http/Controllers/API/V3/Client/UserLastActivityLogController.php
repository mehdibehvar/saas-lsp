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

namespace App\Core\User\Http\Controllers\API\V3\Client;

use App\Core\ActionLog\Utilities\ParseUserAgent;
use App\Core\User\Http\Transformers\V3\Client\UserLastActivityLogTransformer;
use App\Core\User\Repositories\UserLastActivityLogRepository;
use App\Http\Controllers\BaseClientAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserLastActivityLogController extends BaseClientAPIController
{
    public function __construct(UserLastActivityLogRepository $repository, UserLastActivityLogTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function store(Request $request): JsonResponse
    {
        $model = $this->repository->createIfNotExist([
            'user_id'     => $request->user()->id,
            'token_id'    => $request->user()->currentAccessToken()->id,
            'ip'          => $request->ip(),
            'app_version' => $request->headers->get('LSPAPP_VERSION') ?? $request->headers->get('LSPAPP_SDK_VERSION'),
        ], [
            'user_agent' => ParseUserAgent::fromRequest($request),
        ]);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
