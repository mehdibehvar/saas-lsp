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
        $this->moveToMedia($entity);
        $this->updateAttachmentStatus($entity);
    }

    private function moveToMedia($entity): void
    {
        /** @var MediaService $mediaService */
        $mediaService = resolve(MediaService::class);

        $this->storeMultipleMediaFromUrlDTO
            ->getAttachments()
            ->toCollection()
            ->each(function ($attachment) use ($entity, $mediaService) {
                $media = $mediaService->storeFromUrl(new StoreMediaFromUrlDTO(
                    entityId: $entity->id,
                    entityType: $entity->getMorphClass(),
                    fileUrl: $attachment->url,
                    title: $attachment->title,
                    userId: $attachment->user_id,
                    collectionName: $attachment->collection_name,
                    status: $attachment->status,
                    streamId: $attachment->stream_id,
                    streamService: $attachment->stream_service,
                    clearMedia: false
                ));

                $entityColumn = $this->storeMultipleMediaFromUrlDTO->getColumn();
                $entity->update([
                    $this->storeMultipleMediaFromUrlDTO->getColumn() => Str::replace($attachment->url, $media->getUrl(), $entity->{$entityColumn})
                ]);
            });
    }

    private function createAttachments($entity): void
    {
        $uploaderBaseUrl = config('filesystems.disks.uploader.url');
        $attachments = $this->storeMultipleMediaFromUrlDTO->getAttachments()->toCollection();
            $attachments->map(function ($attachment) use ($entity, $uploaderBaseUrl) {
                return [
                    'created_by' => $attachment->user_id,
                    'type' => $attachment->collection_name,
                    'url' => Str::replace($uploaderBaseUrl, '', $attachment->url),
                    'title' => $attachment->title,
                ];
            })->filter()->toArray() ?? [];

        if ($attachments->isEmpty()) {
            $entity->attachments()->attach($attachments);
        }
    }

    private function updateAttachmentStatus($entity): void
    {
        $entity->attachments()
            ->where('type', 'ckeditor')
            ->update([
                'transfer_status' => 'transferred'
            ]);
    }

    public function failed($exception = null)
    {
        logger()->channel('media')->error($exception);
        $entityType = $this->storeMultipleMediaFromUrlDTO->getEntityType();
        $entity = EntitiesMap::getEntity($entityType, $this->storeMultipleMediaFromUrlDTO->getEntityId());

        if (Schema::hasColumn($entityType, 'meta') && isset($entity->meta['transfer_status'])) {
            $entityMeta = $entity->meta;
            $entityMeta['transfer_status'] = 'failed';
            $entity->update(['meta' => $entityMeta]);
        }

        $entity->attachments()->update([
            'transfer_status' => 'failed'
        ]);
    }

    public function tags(): array
    {
        return [
            'media-move',
            'entity-type:' . $this->storeMultipleMediaFromUrlDTO->getEntityType(),
            'entity-id:' . $this->storeMultipleMediaFromUrlDTO->getEntityId()
        ];
    }
}
