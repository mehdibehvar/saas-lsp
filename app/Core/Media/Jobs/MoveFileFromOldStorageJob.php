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

        $entityType = $this->storeMultipleMediaFromUrlDTO->getEntityType();
        $entity = EntitiesMap::getEntity($entityType, $this->storeMultipleMediaFromUrlDTO->getEntityId());
        if (Schema::hasColumn($entityType, 'meta') && isset($entity->meta['transfer_status']) && $entity->meta['transfer_status'] === 'pending') {
            $entityMeta = $entity->meta;
            $entityMeta['transfer_status'] = 'transferred';
            $entity->update(['meta' => $entityMeta]);
        }

        $entity->attachments()->update([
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
