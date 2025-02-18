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

namespace App\Core\Media\Http\Controllers\API\V3\Admin;

use App\Core\Media\DTOs\ClearAllMediaDTO;
use App\Core\Media\DTOs\ClearMediaCollectionDTO;
use App\Core\Media\DTOs\GetAllowedConfigsDTO;
use App\Core\Media\DTOs\LoadAllMediaDTO;
use App\Core\Media\DTOs\LoadMediaCollectionDTO;
use App\Core\Media\DTOs\StoreMediaDTO;
use App\Core\Media\DTOs\StoreMediaForFileModelDTO;
use App\Core\Media\DTOs\UpdateMediaDTO;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Core\Media\Http\Requests\V3\Admin\IndexMediaRequest;
use App\Core\Media\Http\Requests\V3\Admin\StoreFakeMediaRequest;
use App\Core\Media\Http\Requests\V3\Admin\StoreMediaRequest;
use App\Core\Media\Http\Requests\V3\Admin\UpdateMediaRequest;
use App\Core\Media\Http\Requests\V3\Client\ClearMediaRequest;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Media\Repositories\Contracts\MediaRepository;
use App\Core\Media\Services\Contracts\MediaConfigService;
use App\Core\Media\Services\Contracts\MediaService;
use App\Http\Controllers\BaseClientAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminMediaController extends BaseClientAPIController
{
    public function __construct(
        private readonly MediaService $mediaService,
        private readonly MediaConfigService $mediaConfigService
    ) {
        parent::__construct(resolve(MediaRepository::class), resolve(MediaTransformer::class));
    }

    public function list(string $entityType, int $entityId, IndexMediaRequest $request): JsonResponse
    {
        $media = $request->get('collection_name') ? $this->mediaService->loadMediaCollection(new LoadMediaCollectionDTO(
            entityType: $entityType,
            entityId: $entityId,
            collectionName: $request->get('collection_name'),
        )) : $this->mediaService->loadAllMedia(new LoadAllMediaDTO(
            entityType: $entityType,
            entityId: $entityId,
        ));

        return $this->response->success($media->toArray());
    }

    public function showMedia(string $uuid): JsonResponse
    {
        $media = $this->mediaService->show($uuid);

        return $this->response->success($media->toArray());
    }

    public function store(string $entityType, int $entityId, StoreMediaRequest $request): JsonResponse
    {
        $media = $this->mediaService->store(new StoreMediaDTO(
            entityId: $entityId,
            entityType: $entityType,
            file: $request->file('file'),
            collectionName: $request->get('collection_name'),
            title: $request->get('title'),
            keyName: $request->get('key_name'),
            status: $request->get('status') ? MediaStatusEnum::from($request->get('status')) : null,
            clearMedia: (bool) $request->get('clear_media', true),
            uploadStream: (bool) $request->get('upload_stream'),
            mediaCustomRule: $request->get('media_custom_rule')
        ));

        return $this->response->success($media->toArray());
    }

    /**
     * @throws ValidationException
     */
    public function storeFake(StoreFakeMediaRequest $request): JsonResponse
    {
        $media = $this->mediaService->storeForFileModel(new StoreMediaForFileModelDTO(
            uniqueId: $request->get('unique_id'),
            file: $request->file('file'),
            collectionName: $request->get('collection_name'),
            title: $request->get('title'),
            keyName: $request->get('key_name'),
            status: $request->get('status') ? MediaStatusEnum::from($request->get('status')) : null,
            mediaCustomRule: $request->get('media_custom_rule')
        ));

        return $this->response->success($media->toArray());
    }

    public function update(string $uuid, UpdateMediaRequest $request): JsonResponse
    {
        $mediaRecord = $this->repository->where('uuid', $uuid)->firstOrFail();

        $this->authorize('update', $mediaRecord);

        $media = $this->mediaService->update(new UpdateMediaDTO(
            uuid: $uuid,
            title: $request->input('title'),
            status: $request->input('status') ? MediaStatusEnum::from($request->input('status')) : null,
            keyName: $request->input('key_name')
        ));

        return $this->response->success($media->toArray());
    }

    public function delete(string $uuid): JsonResponse
    {
        $mediaRecord = $this->repository->where('uuid', $uuid)->firstOrFail();

        $this->authorize('delete', $mediaRecord);

        $this->mediaService->delete($uuid);

        return $this->response->success();
    }

    public function clear(string $entityType, int $entityId, ClearMediaRequest $request): JsonResponse
    {
        ($request->get('collection_name')) ? $this->mediaService->clearCollection(new ClearMediaCollectionDTO(
            collectionName: $request->get('collection_name'),
            entityType: $entityType,
            entityId: $entityId
        )) : $this->mediaService->clearAll(new ClearAllMediaDTO(
            entityType: $entityType,
            entityId: $entityId
        ));

        return $this->response->success();
    }

    public function allowedConfigs(): JsonResponse
    {
        $allowedConfigs = $this->mediaConfigService->getAllowedConfigs(new GetAllowedConfigsDTO(
            userId: Auth::id()
        ));

        return $this->response->success($allowedConfigs->toArray());
    }
}
