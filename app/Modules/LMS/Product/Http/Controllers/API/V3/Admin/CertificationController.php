<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\CertificationStoreRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\CertificationUpdateRequest;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\CertificationTransformer;
use App\Modules\LMS\Product\Repositories\CertificationRepository;
use App\Modules\LMS\Product\Services\CertificationAction\CertificationActionManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CertificationController extends BaseAdminAPIController
{
    public function __construct(CertificationRepository $repository, CertificationTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function count(CertificationStoreRequest $request): JsonResponse
    {
        $count = resolve(CertificationActionManager::class, ['actionName' => $request->action])
            ->count($request->validated())
        ;

        return $this->response->success([
            'count' => $count,
        ]);
    }

    public function store(CertificationStoreRequest $request): JsonResponse
    {
        resolve(CertificationActionManager::class, ['actionName' => $request->action])
            ->action($request->validated())
        ;

        return $this->response->success();
    }

    public function update(int $id, CertificationUpdateRequest $request): JsonResponse
    {
        $this->repository->update($request->validated(), $id);

        return $this->response->success();
    }
}
