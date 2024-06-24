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


use App\Http\Controllers\BaseClientAPIController;
use App\Modules\CMS\DTOs\HookDownloadDTO;
use App\Modules\CMS\Enums\HookDownloadType;
use App\Modules\CMS\Http\Requests\V3\Client\HookDownloadStoreRequest;
use App\Modules\CMS\Http\Transformers\V3\Client\HookDownloadTransformer;
use App\Modules\CMS\Repositories\HookDownloadRepository;
use App\Modules\CMS\Repositories\HookRepository;
use App\Modules\CMS\Services\HookFileHashMakerService;
use App\Modules\CMS\Services\SendHookFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class HookDownloadController extends BaseClientAPIController
{
    public function __construct(
        private HookDownloadRepository $hookDownloadRepo,
        private HookDownloadTransformer $downloadTransformer,
        private HookRepository $hookRepository,
        private HookFileHashMakerService $hashMaker
    ) {
        parent::__construct($this->hookDownloadRepo, $this->downloadTransformer);
    }

    public function store($hookId, HookDownloadStoreRequest $request): JsonResponse
    {
        $hook = $this->hookRepository->find($hookId);
        $user = Auth::user();
        if(!$hook->download_short_url){
            return $this->response->unprocessableEntity('لینک دانلود یافت نشد');
        }

        if (!$user && $hook->fields['conditions']['required_login']) {
            return $this->response->forbidden('ابتدا لاگین کنید');
        }

        if ($hook->fields['inputs']['full_name']['active']) {
            if (null === $request->get('full_name') || \strlen($request->get('full_name')) < 3) {
                return $this->response->unprocessableEntity('نام و نام خانوادگی حداقل باید ۳ کاراکتر باشد');
            }
        }

        $sendHookFileDto = HookDownloadDTO::fromRequest($request);
        $sendHookFileDto->setHookId($hook->id);
        if ($user) {
            $sendHookFileDto->setUserId($user->id);
        }
        if (isset($user->meta['from_hook']) && $user->meta['from_hook'] === $hook->id) {
            $sendHookFileDto->setIsNewUser(true);
        }

        $hookDownloadType    = $hook->fields['conditions']['hook_download_type'];
        $sendHookFileService = new SendHookFileService($sendHookFileDto, $this->hookDownloadRepo, $this->hashMaker);

        $responseData = match ($hookDownloadType) {
            HookDownloadType::Sendable->value => $sendHookFileService->sendFileLink(),
            HookDownloadType::Showable->value, HookDownloadType::Displayable->value => [
                'short_link' => $sendHookFileService->getFileLink(),
            ]
        };
        logger($responseData);

        return $this->response->success(\is_bool($responseData) ? [] : $responseData);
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

    /* // in base controller we have show method
       // If you want to overwrite show method un-comment it:
    public function show(int $id, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::show($id, $request);
    }
    */

    /* // in base controller we have update method
       // If you want to overwrite update method un-comment it:
    public function update(int $id, FormRequest $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::update($id, resolve(HookDownloadUpdateRequest::class));
    }
    */

    /* // in base controller we have delete method
       // If you want to overwrite delete method un-comment it:
    public function delete(int $id): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::delete($id);
    }
    */

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
