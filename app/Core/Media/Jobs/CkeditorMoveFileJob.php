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

namespace App\Core\Media\Jobs;

use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Media\DTOs\MoveAttachmentCommandDTO;
use App\Core\Media\DTOs\StoreCkeditorMultipleMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CkeditorMoveFileJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly StoreCkeditorMultipleMediaFromUrlDTO $storeMultipleMediaFromUrlDTO
    )
    {
        $this->onQueue('move-media');
    }

    /**
     * @throws ValidationException
     */
    public function handle(): void
    {
        $entityType = $this->storeMultipleMediaFromUrlDTO->getEntityType();
        $entityId = $this->storeMultipleMediaFromUrlDTO->getEntityId();
        $entity = EntitiesMap::getEntity($entityType, $entityId);

        $this->createAttachments($entity);
//        $this->moveToMedia($entity);
//        $this->updateAttachmentStatus($entity);
    }

//    private function moveToMedia($entity): void
//    {
//        /** @var MediaService $mediaService */
//        $mediaService = resolve(MediaService::class);
//
//        $this->storeMultipleMediaFromUrlDTO
//            ->getAttachments()
//            ->toCollection()
//            ->each(function ($attachment) use ($entity, $mediaService) {
//                $media = $mediaService->storeFromUrl(new StoreMediaFromUrlDTO(
//                    entityId: $entity->id,
//                    entityType: $entity->getMorphClass(),
//                    fileUrl: $attachment->url,
//                    title: $attachment->title,
//                    userId: $attachment->user_id,
//                    collectionName: $attachment->collection_name,
//                    status: $attachment->status,
//                    streamId: $attachment->stream_id,
//                    streamService: $attachment->stream_service,
//                    clearMedia: false
//                ));
//
//                $entityColumn = $this->storeMultipleMediaFromUrlDTO->getColumn();
//                $entity->update([
//                    $this->storeMultipleMediaFromUrlDTO->getColumn() => Str::replace($attachment->url, $media->getUrl(), $entity->{$entityColumn})
//                ]);
//            });
//    }

    private function createAttachments($entity): void
    {
        $uploaderBaseUrl = config('filesystems.disks.uploader.url');
        $attachments = $this->storeMultipleMediaFromUrlDTO->getAttachments()->getMoveAttachmentCommandDTOs();
        $order = 1;
        $attachments->each(function (MoveAttachmentCommandDTO $attachmentDTO) use ($entity, $uploaderBaseUrl, &$order) {
            $attachment = $entity->attachments()->firstOrCreate([
                'created_by' => $attachmentDTO->getUserId(),
                'type' => $attachmentDTO->getCollectionName(),
                'url' => Str::replace($uploaderBaseUrl, '', $attachmentDTO->getUrl()),
                'title' => $attachmentDTO->getTitle(),
                'size' => 0,
//                'order' => $order,
            ]);

            $attachmentDTO->setAttachmentId($attachment->id);
            $this->moveAttachmentToMedia($entity, $attachmentDTO);
            $order++;
        });
//            $attachments->map(function ($attachment) use ($entity, $uploaderBaseUrl) {
//                return [
//                    'created_by' => $attachment->user_id,
//                    'type' => $attachment->collection_name,
//                    'url' => Str::replace($uploaderBaseUrl, '', $attachment->url),
//                    'title' => $attachment->title,
//                ];
//            })->filter()->toArray() ?? [];
//
//        if ($attachments->isEmpty()) {
//            $entity->attachments()->attach($attachments);
//        }
    }

    private function moveAttachmentToMedia($entity, MoveAttachmentCommandDTO $attachmentDTO): void
    {
        /** @var MediaService $mediaService */
        $mediaService = resolve(MediaService::class);

        $media = $mediaService->storeFromUrl(new StoreMediaFromUrlDTO(
            entityId: $entity->id,
            entityType: $entity->getMorphClass(),
            fileUrl: $attachmentDTO->getUrl(),
            title: $attachmentDTO->getTitle(),
            userId: $attachmentDTO->getUserId(),
            collectionName: $attachmentDTO->getCollectionName(),
            status: $attachmentDTO->getStatus(),
            streamId: $attachmentDTO->getStreamId(),
            streamService: $attachmentDTO->getStreamService(),
            clearMedia: false,
            attachmentId: $attachmentDTO->getAttachmentId()
        ));

        $entityColumn = $this->storeMultipleMediaFromUrlDTO->getColumn();
        $entity->update([
            $this->storeMultipleMediaFromUrlDTO->getColumn() => Str::replace($attachmentDTO->getUrl(), $media->getUrl(), $entity->{$entityColumn})
        ]);

        $this->updateAttachmentStatus($entity, $attachmentDTO->getAttachmentId());
    }

    private function updateAttachmentStatus($entity, int $attachmentId): void
    {
        HasAttachment::query()
            ->where([
                'entity_id' => $entity->id,
                'entity_type' => $entity->getMorphClass(),
                'attachment_id' => $attachmentId,
                'transfer_status' => 'starting'
            ])
            ->whereHas('attachment', function ($query) {
                $query->where('type', 'ckeditor');
            })
            ->update([
                'transfer_status' => 'transferred',
                'transfer_error' => null
            ]);
    }

    public function failed($exception = null): void
    {
        logger()->channel('media')->error($exception);

        HasAttachment::query()
            ->where([
                'entity_id' => $this->storeMultipleMediaFromUrlDTO->getEntityId(),
                'entity_type' => $this->storeMultipleMediaFromUrlDTO->getEntityType(),
                'transfer_status' => 'starting'
            ])
            ->whereHas('attachment', function ($query) {
                $query->where('type', 'ckeditor');
            })
            ->update([
                'transfer_status' => 'failed',
                'transfer_error' => $exception->getMessage()
            ]);

        HasAttachment::query()
            ->where([
                'entity_id' => $this->storeMultipleMediaFromUrlDTO->getEntityId(),
                'entity_type' => $this->storeMultipleMediaFromUrlDTO->getEntityType(),
                'transfer_status' => 'starting'
            ])
            ->whereHas('attachment', function ($query) {
                $query->where('type', 'ckeditor');
            })
            ->whereHas('media')
            ->update([
                'transfer_status' => 'transferred',
                'transfer_error' => null
            ]);

        HasAttachment::query()
            ->where([
                'entity_id' => $this->storeMultipleMediaFromUrlDTO->getEntityId(),
                'entity_type' => $this->storeMultipleMediaFromUrlDTO->getEntityType(),
                'transfer_status' => 'starting'
            ])
            ->whereHas('attachment', function ($query) {
                $query->where('type', 'ckeditor');
            })
            ->whereDoesntHave('media')
            ->update([
                'transfer_status' => 'failed'
            ]);
    }

    public function tags(): array
    {
        return [
            'media-move',
            'ckeditor',
            'entity-type:' . $this->storeMultipleMediaFromUrlDTO->getEntityType(),
            'entity-id:' . $this->storeMultipleMediaFromUrlDTO->getEntityId()
        ];
    }
}
