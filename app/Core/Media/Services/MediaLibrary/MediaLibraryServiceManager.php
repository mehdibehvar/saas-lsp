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

namespace App\Core\Media\Services\MediaLibrary;

use App\Core\Access\Enums\RoleLevel;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Media\DTOs\AddFileToModelDTO;
use App\Core\Media\DTOs\AddFileToModelFromUrlDTO;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\DTOs\ClearAllMediaDTO;
use App\Core\Media\DTOs\ClearMediaCollectionDTO;
use App\Core\Media\DTOs\CopyMediaToModelDTO;
use App\Core\Media\DTOs\LoadAllMediaDTO;
use App\Core\Media\DTOs\LoadMediaCollectionDTO;
use App\Core\Media\DTOs\MoveMediaToModelDTO;
use App\Core\Media\DTOs\StoreMediaDTO;
use App\Core\Media\DTOs\StoreMediaForFileModelDTO;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaForFileModelDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\DTOs\UpdateMediaDTO;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Entities\File;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Events\MediaUploadedEvent;
use App\Core\Media\Exceptions\MediaExceptions;
use App\Core\Media\Jobs\UploadToStreamServiceJob;
use App\Core\Media\Repositories\FileModelRepository;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaFile;
use App\Core\Media\Utilities\MediaTimeLogger;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\Media\ValueObjects\Contracts\MediaCollectionValueObjectContract;
use App\Core\Media\ValueObjects\Contracts\MediaValueObjectContract;
use App\Core\Media\ValueObjects\MediaLibrary\MediaLibraryCollectionValueObject;
use App\Core\Media\ValueObjects\MediaLibrary\MediaLibraryValueObject;
use App\Services\EntitiesMapService;
use App\Core\User\Repositories\UserRepository;
use App\Modules\HR\Shared\Utilities\EmployeePositionUtility;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaLibraryServiceManager implements MediaService
{
    private MediaTimeLogger $mediaTimeLoggerService;

    public function __construct(
        private readonly FileModelRepository $fileModelRepository,
        private readonly UserRepository      $userRepository
    )
    {
        $this->setMediaConfig();
    }

    /**
     * Store new file for entity model.
     *
     * @throws ValidationException
     * @throws \Exception
     */
    public function store(StoreMediaDTO $DTO): MediaValueObjectContract
    {
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Editor);
        $this->mediaTimeLoggerService = MediaTimeLogger::getInstance();
        $this->mediaTimeLoggerService->start('total-time');
        $this->runValidations($DTO->getFile(), $DTO->getFile()->getMimeType(), $DTO->getCollectionName());
        $media = DB::transaction(function () use ($DTO, $realModel) {
            $this->mediaTimeLoggerService->addLog('MimeType', $DTO->getFile()->getMimeType());
            $this->mediaTimeLoggerService->addLog('Size', byte_to_readable($DTO->getFile()->getSize()));
            $this->mediaTimeLoggerService->addLog('Entity Type', $realModel->getTable());
            $this->mediaTimeLoggerService->addLog('Entity Id', $realModel->id);

            if ($DTO->getClearMedia()) {
                $this->mediaTimeLoggerService->start('clear_collection_media');
                $DTO->getCollectionName()
                    ? $realModel->clearMediaCollection($DTO->getCollectionName())
                    : $this->clearAll(new ClearAllMediaDTO(
                    entityType: $DTO->getEntityType(),
                    entityId: $DTO->getEntityId()
                ));
                $this->mediaTimeLoggerService->finish('clear_collection_media');
            }

            $media = $this->addFileToModel(new AddFileToModelDTO(
                file: $DTO->getFile(),
                entity: $realModel,
                title: $DTO->getTitle(),
                keyName: $DTO->getKeyName(),
                collectionName: $DTO->getCollectionName(),
                status: $DTO->getStatus()
            ));
            $this->mediaTimeLoggerService->addLog('Media Id', $media->id);

            if (
                $DTO->getUploadStream()
                && $DTO->getCollectionName() === MediaCollectionEnum::VIDEO->value
            ) {
                UploadToStreamServiceJob::dispatch($realModel, $media);
            }

            event(new MediaUploadedEvent($media));

            return $media;
        });
        $this->mediaTimeLoggerService->finish('total-time');

        $this->mediaTimeLoggerService->start('show_media');
        $mediaRecord = $this->show($media->uuid);
        $this->mediaTimeLoggerService->finish('show_media');
        $this->mediaTimeLoggerService->log();
        return $mediaRecord;
    }

    /**
     * @throws ValidationException
     * @throws \Exception
     */
    public function storeFromUrl(StoreMediaFromUrlDTO $DTO): MediaValueObjectContract
    {
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Editor, false);
        if ($this->attachmentIsTransferred($realModel, $DTO->getAttachmentId(), $DTO->getCollectionName())) {
            $hasAttachment = HasAttachment::query()
                ->where([
                    'entity_id' => $realModel->id,
                    'attachment_id' => $DTO->getAttachmentId(),
                    'entity_type' => $realModel->getMorphClass(),
                ])
                ->whereHas('media')
                ->first();

            if ($hasAttachment?->media) {
                return $this->show($hasAttachment->media->uuid);
            }
        }

        $this->startAcknowledgeAttachment($realModel, $DTO->getAttachmentId(), $DTO->getCollectionName());
//        $this->runValidations(MimeTypeManager::getMimeType($DTO->getFileUrl()), $DTO->getCollectionName());
        $media = DB::transaction(function () use ($DTO, $realModel) {

            if ($DTO->getClearMedia()) {
                $DTO->getCollectionName()
                    ? $realModel->clearMediaCollection($DTO->getCollectionName())
                    : $this->clearAll(new ClearAllMediaDTO(
                    entityType: $DTO->getEntityType(),
                    entityId: $DTO->getEntityId()
                ));
            }

            $media = $this->addFileToModelFromUrl($realModel, new AddFileToModelFromUrlDTO(
                url: $DTO->getFileUrl(),
                title: $DTO->getTitle(),
                userId: $DTO->getUserId(),
                collectionName: $DTO->getCollectionName(),
                status: $DTO->getStatus(),
                streamId: $DTO->getStreamId(),
                streamService: $DTO->getStreamService(),
            ));

            $this->acknowledgeAttachment($realModel, $DTO->getAttachmentId(), $DTO->getCollectionName(), $media->id);

            return $media;
        });

        return $this->show($media->uuid);
    }

    /**
     * @throws ValidationException
     * @throws \Exception
     */
    public function storeMultipleFromUrl(StoreMultipleMediaFromUrlDTO $DTO): MediaCollectionValueObjectContract
    {
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Editor, false);

//            if ($DTO->getClearMedia()) {
//                $DTO->getCollectionName()
//                    ? $realModel->clearMediaCollection($DTO->getCollectionName())
//                    : $this->clearAll(new ClearAllMediaDTO(
//                    entityType: $DTO->getEntityType(),
//                    entityId: $DTO->getEntityId(),
//                    checkAccess: false
//                ));
//            }

        foreach ($DTO->getAttachments()->toArray() as $attachment) {

            if ($this->attachmentIsTransferred($realModel, $attachment['attachment_id'], $attachment['collection_name'])) {
                continue;
            }
            $this->startAcknowledgeAttachment($realModel, $attachment['attachment_id'], $attachment['collection_name']);

            DB::transaction(function () use ($DTO, $attachment, $realModel) {
//              $this->runValidations(MimeTypeManager::getMimeType($attachment['url']), $attachment['collection_name']);
                $media = $this->addFileToModelFromUrl($realModel, new AddFileToModelFromUrlDTO(
                    url: $attachment['url'],
                    title: $attachment['title'],
                    userId: $attachment['user_id'],
                    collectionName: $attachment['collection_name'],
                    status: $attachment['status'],
                    streamId: $attachment['stream_id'],
                    streamService: $attachment['stream_service'],
                ));

                $this->acknowledgeAttachment($realModel, $attachment['attachment_id'], $attachment['collection_name'], $media->id);
            });
        }

        return $this->loadMediaCollection(new LoadMediaCollectionDTO(
            entityType: $DTO->getEntityType(),
            entityId: $DTO->getEntityId(),
            collectionName: $DTO->getCollectionName(),
            checkAccess: false
        ));
    }

    /**
     * Store new file for file model to move them to entity model later.
     *
     * @throws ValidationException
     */
    public function storeForFileModel(StoreMediaForFileModelDTO $DTO): MediaValueObjectContract
    {
        $media = DB::transaction(function () use ($DTO) {

            $this->runValidations($DTO->getFile(), $DTO->getFile()->getMimeType(), $DTO->getCollectionName());
            $fileModel = $this->firstOrCreateFileModel($DTO->getUniqueId());
            $this->mediaTimeLoggerService = MediaTimeLogger::getInstance();
            $this->mediaTimeLoggerService->start('total-time');
            $this->mediaTimeLoggerService->addLog('MimeType', $DTO->getFile()->getMimeType());
            $this->mediaTimeLoggerService->addLog('Size', byte_to_readable($DTO->getFile()->getSize()));
            $this->mediaTimeLoggerService->addLog('Entity type', $fileModel->getTable());
            $this->mediaTimeLoggerService->addLog('Entity id', $fileModel->id);

            return $this->addFileToModel(new AddFileToModelDTO(
                file: $DTO->getFile(),
                entity: $fileModel,
                title: $DTO->getTitle(),
                keyName: $DTO->getKeyName(),
                collectionName: $DTO->getCollectionName(),
                status: $DTO->getStatus()
            ));
        });
        $this->mediaTimeLoggerService->finish('total-time');

        $this->mediaTimeLoggerService->start('show_media');

        $mediaRecord = $this->show($media->uuid);
        $this->mediaTimeLoggerService->finish('show_media');
        $this->mediaTimeLoggerService->addLog('Media id', $media->id);
        $this->mediaTimeLoggerService->log();
        return $mediaRecord;
    }

    /**
     * Store multiple files for file model to move them to entity model later.
     *
     * @throws ValidationException
     */
    public function storeMultipleForFileModel(StoreMultipleMediaForFileModelDTO $DTO): ?MediaCollectionValueObjectContract
    {
        $fileModel = DB::transaction(function () use ($DTO) {

            $this->firstOrCreateFileModel($DTO->getUniqueId());
            $fileModel = $this->getFileModel($DTO->getUniqueId());
            if (!$fileModel) {
                return null;
            }

            foreach ($DTO->getFiles()->toArray() as $file) {
                $this->runValidations($file, $file->getMimeType(), $DTO->getCollectionName());
                $this->addFileToModel(new AddFileToModelDTO(
                    file: $file->getFile(),
                    entity: $fileModel,
                    title: $file->getTitle(),
                    keyName: $file->getKeyName(),
                    collectionName: $DTO->getCollectionName(),
                    status: $file->getStatus()
                ));
            }
            return $fileModel;
        });

        return $this->loadMediaCollection(new LoadMediaCollectionDTO(
            entityType: $fileModel->getTable(),
            entityId: $fileModel->id,
            collectionName: $DTO->getCollectionName()
        ));
    }

    /**
     *  Assign media from file model to real model.
     *
     * @throws \Exception
     */
    public function assignToModel(AssignMediaToModelDTO $DTO): MediaCollectionValueObjectContract
    {
        $this->validateCollectionName($DTO->getCollectionName());
        $fileModel = $this->getFileModel($DTO->getUniqueId());
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Editor);

        if ($fileModel) {
            $fileModel->media->each(static function ($media) use ($realModel, $DTO): void {
                $media->update([
                    'model_type' => $realModel->getMorphClass(),
                    'model_id' => $realModel->id,
                ]);
            });
        }

        return $this->loadMediaCollection(new LoadMediaCollectionDTO(
            entityType: $DTO->getEntityType(),
            entityId: $DTO->getEntityId(),
            collectionName: $DTO->getCollectionName()
        ));
    }

    /**
     * Move all media from source model to destination model.
     *
     * @throws \Exception
     */
    public function moveToModel(MoveMediaToModelDTO $DTO): MediaCollectionValueObjectContract
    {
        DB::transaction(function () use ($DTO) {
            $this->validateCollectionName($DTO->getCollectionName());
            $srcModel = $this->getRealModel($DTO->getSrcEntityType(), $DTO->getSrcEntityId(), RoleLevel::Editor);
            $destModel = $this->getRealModel($DTO->getDestEntityType(), $DTO->getDestEntityId(), RoleLevel::Editor);

            if (!$srcModel || !$destModel) {
                throw MediaExceptions::sourceModelNotFound();
            }

            $srcModel->media->each(static function ($media) use ($destModel, $DTO): void {
                $media->move($destModel, $DTO->getCollectionName());
            });
        });

        return $this->loadMediaCollection(new LoadMediaCollectionDTO(
            entityType: $DTO->getDestEntityType(),
            entityId: $DTO->getDestEntityId(),
            collectionName: $DTO->getCollectionName()
        ));
    }

    /**
     * Load media collection from entity model.
     */
    public function loadMediaCollection(LoadMediaCollectionDTO $DTO): MediaCollectionValueObjectContract
    {
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Reader, $DTO->getCheckAccess());
        $mediaCollection = $realModel->getMedia($DTO->getCollectionName() ?? '*');

        return new MediaLibraryCollectionValueObject($mediaCollection);
    }

    /**
     * Load all media from entity model.
     */
    public function loadAllMedia(LoadAllMediaDTO $DTO): MediaCollectionValueObjectContract
    {
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Reader);
        $mediaCollections = $realModel->getMedia('*');

        return new MediaLibraryCollectionValueObject($mediaCollections);
    }

    /**
     * Clear all media from entity model.
     */
    public function clearAll(ClearAllMediaDTO $DTO): void
    {
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Editor, $DTO->getCheckAccess());
        foreach (MediaCollectionEnum::getValues() as $mediaCollectionName) {
            $realModel->clearMediaCollection($mediaCollectionName);
        }
    }

    /**
     * Clear media collection from entity model.
     */
    public function clearCollection(ClearMediaCollectionDTO $DTO): void
    {
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Editor);
        $realModel->clearMediaCollection($DTO->getCollectionName());
    }

    /**
     * Delete media by id.
     */
    public function delete(string $uuid): void
    {
        $media = $this->getMediaByUUID($uuid);
        $filePath = $media->getPath();
        if (!MediaLibrary::query()->where('path', $media->path)->whereNot('id', $media->id)->exists()) {
            Storage::disk(config('media-library.disk_name'))->delete($filePath);
        }
        $media->delete();
    }

    /**
     * Copy media by uuid.
     */
    public function copy(CopyMediaToModelDTO $DTO): void
    {
        $media = $this->getMediaByUUID($DTO->getUUID());
        $realModel = $this->getRealModel($DTO->getEntityType(), $DTO->getEntityId(), RoleLevel::Editor);

        $clonedMedia = $media->replicate();
        $clonedMedia->model_type = $realModel->getMorphClass();
        $clonedMedia->model_id = $realModel->id;
        $clonedMedia->uuid = (string) Str::uuid();
        $clonedMedia->save();
    }

    /**
     * Show media by id.
     */
    public function show(string $uuid): MediaValueObjectContract
    {
        return new MediaLibraryValueObject($this->getMediaByUUID($uuid));
    }

    /**
     * Show media by id.
     */
    public function showByUniqueId(string $uniqueId): ?MediaValueObjectContract
    {
        $file = File::query()->where('unique_id', $uniqueId)->first();
        if (!$file) {
            return null;
        }
        if (!($media = $file->media->firstOrFail())) {
            return null;
        }
        return new MediaLibraryValueObject($media);
    }

    /**
     * Update only title and status of media.
     */
    public function update(UpdateMediaDTO $DTO): MediaValueObjectContract
    {
        $media = $this->getMediaByUUID($DTO->getUuid());

        $media->update([
            'title' => $DTO->getTitle(),
            'status' => $DTO->getStatus()->value,
            'key_name' => $DTO->getKeyName()
        ]);

        return new MediaLibraryValueObject($media);
    }

    private function addFileToModel(AddFileToModelDTO $DTO): ?MediaEntityContract
    {
        if ($DTO->getFile()) {
            $metaData = MediaFile::getMetaData($DTO->getFile());

            if (!$DTO->getCollectionName()) {
                $collectionName = $this->getDefaultMediaCollection($DTO->getFile());
            } else {
                $collectionName = $DTO->getCollectionName();
            }

            $this->mediaTimeLoggerService->start('media-obj-init');
            $media = $DTO->getEntity()
                ?->addMedia($DTO->getFile())
                ->usingName(MediaFile::sanitizeFileName($DTO->getFile()->getClientOriginalName()))
                ->withCustomProperties($metaData);
            $this->mediaTimeLoggerService->finish('media-obj-init');
            $this->mediaTimeLoggerService->start('save-and-upload-to-disk');
            $media = $media->toMediaCollection($collectionName);
            $this->mediaTimeLoggerService->finish('save-and-upload-to-disk');
//                ->withCustomProperties($metaData)
//                ->toMediaCollection($collectionName);

            $this->mediaTimeLoggerService->start('update_media_other_columns');
            $this->cacheToRemove($media, $DTO->getFile());

            $media->update([
                'title' => html_anti_xss($DTO->getTitle()),
                'key_name' => html_anti_xss($DTO->getKeyName()),
                'status' => $DTO->getStatus()->value,
//                'original_name' => html_anti_xss($DTO->getFile()->getClientOriginalName()),
                'path' => $media->getPath(),
                'user_id' => Auth::id(),
            ]);
            $this->mediaTimeLoggerService->finish('update_media_other_columns');

            return $media;
        }

        return null;
    }

    private function addFileToModelFromUrl($model, AddFileToModelFromUrlDTO $attachment): ?MediaEntityContract
    {
        $media = null;
        $collectionName = $attachment->getCollectionName();
        if ($attachment->getUrl()) {
//            $originalName = MediaFile::getMediaOriginalNameFromUrl($attachment->getUrl());
            if (!$collectionName) {
                $mimeType = MimeTypeManager::getMimeType($attachment->getUrl());
                $collectionName = MimeTypeManager::getDefaultMediaCollection($mimeType);
            }

            /**
             * @Important Notice: Please don't use withCustomProperties for addMediaFromUrl method,
             * it's used in the InteractsWithCoreMedia trait
             * */
            $media = $model?->addMediaFromUrl($attachment->getUrl())
//                ->withCustomProperties($metaData)
                ->toMediaCollection($collectionName);

            $userId = null;
            if ($this->userRepository->where('id', '=', $attachment->getUserId())->count() > 0) {
                $userId = $attachment->getUserId();
            }
            $media->update([
                'title' => html_anti_xss($attachment->getTitle()),
                'stream_id' => $attachment->getStreamId(),
                'stream_service' => $attachment->getStreamService(),
                'status' => $attachment->getStatus(),
                'user_id' => $userId,
//                'original_name' => $originalName,
                'path' => $media->getPath(),
            ]);

            $this->cacheToRemove($media, $model->getMediaTmpFile());
        }
        return $media;
    }

    private function getFileModel(?string $uniqueId): ?File
    {
        if (!$uniqueId) {
            return null;
        }

        //        if (!$fakeModel) {
        //            throw new \Exception('Fake model not found');
        //        }
        return $this->fileModelRepository->where('unique_id', $uniqueId)->first();
    }

    private function firstOrCreateFileModel(?string $uniqueId): ?File
    {
        if ($uniqueId) {
            return $this->fileModelRepository->firstOrCreate([
                'unique_id' => $uniqueId,
            ]);
        }

        return null;
    }

    /**
     * @throws \Exception
     */
    private function getRealModel(string $entityType, int $entityId, RoleLevel $roleLevel, bool $checkAccess = true): Model
    {
        $entity = EntitiesMapService::getEntity($entityType, $entityId);

        if (!$entity) {
            throw MediaExceptions::entityNotFound();
        }

        if (
            $checkAccess
            && $entity->getModuleName() != (new File())->getModuleName()
            && !has_min_access($roleLevel, $entity->getModuleName(), Auth::user())
            && !$this->isOwnerEntity($entity)
        ) {
            throw MediaExceptions::moduleAccessDenied();
        }

        return $entity;
    }

    /**
     * @throws ValidationException
     */
    private function runValidations($file, string $mimeType, ?string $collectionName, bool $checkAccess = true): void
    {
        if ($collectionName && $checkAccess) {
            $this->validateCollectionName($collectionName);
            $this->validateCollectionMimeType($mimeType, $collectionName);
            $this->validateCollectionFileSize($file, $collectionName);
        }
        if ($checkAccess) {
            $this->validatePositionMimeType($mimeType);
        }
    }

    /**
     * @throws ValidationException
     */
    private function validateCollectionName(?string $collectionName): void
    {
        if ($collectionName) {
            Validator::make([
                'collection_name' => $collectionName,
            ], [
                'collection_name' => ['string', 'in:' . implode(',', MediaCollectionEnum::getValues())],
            ])->validate();
        }
    }

    /**
     * @throws ValidationException
     */
    private function validateCollectionMimeType(string $mimeType, string $collectionName): void
    {
        $allowedMimeTypes = MimeTypeManager::getMediaCollectionMimeTypes(MediaCollectionEnum::from($collectionName))
            ->toArray();
        if (!empty($allowedMimeTypes) && !\in_array($mimeType, $allowedMimeTypes, true)) {
            throw ValidationException::withMessages([
                'file' => 'شما مجاز به آپلود فایل با این فرمت نمی باشید.',
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    private function validateCollectionFileSize($file, string $collectionName): void
    {
        $allowedFileSize = MimeTypeManager::getMediaCollectionFileSize(MediaCollectionEnum::from($collectionName));
        if (!is_null($allowedFileSize) && $file->getSize() > $allowedFileSize) {
            $humanReadableFileSize = humanReadableFileSize($allowedFileSize);
            throw ValidationException::withMessages([
                'file' => sprintf('حجم فایل بیشتر از حد مجاز (%s) است.', $humanReadableFileSize),
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    private function validatePositionMimeType(string $mimeType): void
    {
        $allowedMimeTypes = MimeTypeManager::getMediaPositionMimeTypes()->toArray();

        if ($allowedMimeTypes === ['*']) {
            return;
        }

        if (!empty($allowedMimeTypes) && !\in_array($mimeType, $allowedMimeTypes, true)) {
            throw ValidationException::withMessages([
                'file' => 'This file type is not allowed for your position.',
            ]);
        }
    }

    private function getDefaultMediaCollection($file): string
    {
        $mimeType = $file->getMimeType();

        return MimeTypeManager::getDefaultMediaCollection($mimeType);
    }

    private function getMediaByUUID(string $uuid): MediaLibrary
    {
        return MediaLibrary::query()
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    private function isOwnerEntity(Model $entity): bool
    {
        if (EmployeePositionUtility::isUserAnSimpleUser(Auth::user())) {
            return $entity->getOwnerId() === Auth::id();
        }
        return true;
    }

    private function setMediaConfig(): void
    {
        ini_set('memory_limit', config('media.memory_limit'));
        ini_set('max_execution_time', config('media.max_execution_time'));
    }

    private function cacheToRemove(MediaLibrary $media, $file): void
    {
        Cache::remember('remove_tmp_file_' . $media->id, now()->addDay(), function () use ($file) {
            return $file->getRealPath();
        });
    }

    //@TODO: Remove this method and usages after move media command is removed and unnecessary
    private function acknowledgeAttachment($entity, ?int $attachmentId, string $collectionName, int $mediaId): void
    {
        if (!isset($attachmentId) && $entity->getMorphClass() === (new Product())->getMorphClass()) {
            $attachmentType = $this->getLMSProductAttachmentType($collectionName);
            if (!$attachmentType) {
                return;
            }
            $meta = $entity->meta;
            $meta['media_id'][$attachmentType] = $mediaId;
            $entity->update(['meta' => $meta]);
            return;
        }
        HasAttachment::query()
            ->where([
                'entity_id' => $entity->id,
                'attachment_id' => $attachmentId,
                'entity_type' => $entity->getMorphClass(),
            ])->update([
                'media_id' => $mediaId,
            ]);
    }

    //@TODO: Remove this method and usages after move media command is removed and unnecessary
    private function startAcknowledgeAttachment($entity, ?int $attachmentId, string $collectionName): void
    {
        if (!isset($attachmentId) && $entity->getMorphClass() === (new Product())->getMorphClass()) {
            $attachmentType = $this->getLMSProductAttachmentType($collectionName);
            if (!$attachmentType) {
                return;
            }
            $meta = $entity->meta;
            $meta['transfer_attachment_type'] = $attachmentType;
            $entity->update(['meta' => $meta]);
            return;
        }
        HasAttachment::query()
            ->where([
                'entity_id' => $entity->id,
                'attachment_id' => $attachmentId,
                'entity_type' => $entity->getMorphClass(),
            ])->update([
                'transfer_status' => 'starting',
            ]);
    }

    //@TODO: Remove this method and usages after move media command is removed and unnecessary
    private function attachmentIsTransferred($entity, ?int $attachmentId, string $collectionName): bool
    {
        if (!isset($attachmentId) && $entity->getMorphClass() === (new Product())->getMorphClass()) {
            $attachmentType = $this->getLMSProductAttachmentType($collectionName);
            return isset($entity->meta['media_id'][$attachmentType]);
        }
        $hasAttachment = HasAttachment::query()
            ->where([
                'entity_id' => $entity->id,
                'attachment_id' => $attachmentId,
                'entity_type' => $entity->getMorphClass(),
            ])
            ->whereHas('media')
            ->exists();

        if ($hasAttachment) {
            HasAttachment::query()
                ->where([
                    'entity_id' => $entity->id,
                    'attachment_id' => $attachmentId,
                    'entity_type' => $entity->getMorphClass(),
                ])
                ->whereHas('media')
                ->update([
                    'transfer_status' => 'transferred',
                    'transfer_error' => null,
                ]);
            return true;
        }
        return false;
    }

    //@TODO: Remove this method and usages after move media command is removed and unnecessary
    private function getLMSProductAttachmentType(string $collectionName): string
    {
        return match ($collectionName) {
            MediaCollectionEnum::DOCUMENT->value => 'catalogue',
            MediaCollectionEnum::VIDEO->value => 'intro_video',
            MediaCollectionEnum::BANNER->value => 'banner',
            MediaCollectionEnum::ICON->value => 'icon_single_color',
            MediaCollectionEnum::ICON_MULTIPLE_COLOR->value => 'icon_multi_color',
            default => 'unknown',
        };
    }
}
