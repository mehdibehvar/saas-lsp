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

namespace App\Modules\CMS\Http\Controllers\API\V3\Client;

use App\Core\Platform\Repositories\SettingRepository;
use App\Criteria\RequestCriteria;
use App\Criteria\WhereCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\CMS\DTOs\SendHookFileDTO;
use App\Modules\CMS\Enums\HookDownloadType;
use App\Modules\CMS\Http\Requests\V3\Client\HookDownloadStoreRequest;
use App\Modules\CMS\Http\Transformers\V3\Client\HookTransformer;
use App\Modules\CMS\Repositories\HookDownloadRepository;
use App\Modules\CMS\Repositories\HookRepository;
use App\Modules\CMS\Services\SendHookFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HookController extends BaseClientAPIController
{
    private HookDownloadRepository $hookDownloadRepo;

    private SettingRepository $settingRepository;

    public function __construct()
    {
        $this->hookDownloadRepo  = resolve(HookDownloadRepository::class);
        $this->settingRepository = resolve(SettingRepository::class);
        parent::__construct(resolve(HookRepository::class), resolve(HookTransformer::class));
    }

    public function sendFile($hookId, HookDownloadStoreRequest $request)
    {
        $hook = $this->repository->find($hookId);
        $user = auth()->user();
        if (!$user && $hook->fields['conditions']['required_login']) {
            return $this->response->failed('ابتدا لاگین کنید');
        }

        $sendHookFileDto = SendHookFileDTO::fromRequest($request);
        $sendHookFileDto->setHookId($hook->id);
        if ($user) {
            $sendHookFileDto->setUserId($user->id);
        }

        $hookDownloadType = $this->settingRepository
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'key',
                'value'  => 'cms_hook_download_type',
            ]))->first()->value
        ;

        $sendHookFileService = new SendHookFileService($sendHookFileDto);

        if (HookDownloadType::Sendable->value === $hookDownloadType) {
            $sendHookFileService->sendFileLink();

            return $this->response->success();
        }

        $shortLink = $sendHookFileService->getFileLink();

        return $this->response->success([
            'short_link' => $shortLink,
        ]);
    }

    public function show(int|string $slug, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository->findWhere([
            'slug' => $slug,
        ]);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have store method
       // If you want to overwrite store method un-comment it:
    public function store(FormRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, HookUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
