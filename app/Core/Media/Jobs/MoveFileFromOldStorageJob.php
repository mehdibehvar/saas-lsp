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
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class MoveFileFromOldStorageJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly StoreMultipleMediaFromUrlDTO $storeMultipleMediaFromUrlDTO
    )
    {
        $this->onQueue('move-media');
    }

    /**
     * @throws ValidationException
     */
    public function handle(): void
    {
        /** @var MediaService $mediaService */
        $mediaService = resolve(MediaService::class);
        $mediaService->storeMultipleFromUrl($this->storeMultipleMediaFromUrlDTO);

        // We should get entity after storing media, Don't move this line before storing media
        $entityType = $this->storeMultipleMediaFromUrlDTO->getEntityType();
        $entity = EntitiesMap::getEntity($entityType, $this->storeMultipleMediaFromUrlDTO->getEntityId());
        if (
            $this->storeMultipleMediaFromUrlDTO->getUpdateEntityTable()
            && Schema::hasColumn($entityType, 'meta')
            && isset($entity->meta['transfer_status'])
            && $entity->meta['transfer_status'] === 'pending'
        ) {
            $entityMeta = $entity->meta;
            $entityMeta['transfer_status'] = 'transferred';
            unset($entityMeta['transfer_error']);
            unset($entityMeta['transfer_attachment_type']);
            $entity->update(['meta' => $entityMeta]);
            return;
        }

        $this->markAsTransferred($entity);
    }

    private function markAsTransferred($entity): void
    {
        $entity->attachments()->update([
            'transfer_status' => 'transferred',
            'transfer_error' => null
        ]);
    }

    public function failed($exception = null): void
    {
        logger()->channel('media')->error($exception);
        $entityType = $this->storeMultipleMediaFromUrlDTO->getEntityType();
        $entity = EntitiesMap::getEntity($entityType, $this->storeMultipleMediaFromUrlDTO->getEntityId());

        if (
            $this->storeMultipleMediaFromUrlDTO->getUpdateEntityTable()
            && Schema::hasColumn($entityType, 'meta')
            && isset($entity->meta['transfer_status'])
        ) {
            $entityMeta = $entity->meta;
            $entityMeta['transfer_status'] = 'failed';
            $attachmentType = $entityMeta['transfer_attachment_type'];
            $transferError = $entityMeta['transfer_error'] ?? [];

            // Delete transfer error for media that has been transferred successfully
            $deleteTransferErrorKeys = isset($entity->meta['media_id']) ? array_keys($entity->meta['media_id']) : [];
            foreach ($deleteTransferErrorKeys as $deleteTransferErrorKey) {
                unset($transferError[$deleteTransferErrorKey]);
            }

            $entityMeta['transfer_error'] = array_merge($transferError, [
                $attachmentType => $exception->getMessage()
            ]);
            $entity->update(['meta' => $entityMeta]);
            return;
        }

        HasAttachment::query()
            ->where('entity_id', $this->storeMultipleMediaFromUrlDTO->getEntityId())
            ->where('entity_type', $this->storeMultipleMediaFromUrlDTO->getEntityType())
            ->where('transfer_status', 'starting')
            ->update([
                'transfer_status' => 'failed',
                'transfer_error' => $exception->getMessage()
            ]);

        HasAttachment::query()
            ->where('entity_id', $this->storeMultipleMediaFromUrlDTO->getEntityId())
            ->where('entity_type', $this->storeMultipleMediaFromUrlDTO->getEntityType())
            ->whereHas('media')
            ->update([
                'transfer_status' => 'transferred',
                'transfer_error' => null
            ]);

        HasAttachment::query()
            ->where('entity_id', $this->storeMultipleMediaFromUrlDTO->getEntityId())
            ->where('entity_type', $this->storeMultipleMediaFromUrlDTO->getEntityType())
            ->whereDoesntHave('media')
            ->update([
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
