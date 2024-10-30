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

use App\Core\Media\DTOs\MoveAttachmentCommandCollectionDTO;
use App\Core\Media\DTOs\MoveAttachmentCommandDTO;
use App\Core\Media\DTOs\StoreCkeditorMultipleMediaFromUrlDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Validation\ValidationException;

class CkeditorEntityMoveFileJob implements ShouldQueue
{
    private readonly array $testEntities;

    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly string $model,
        private readonly string $column,
        private readonly ?string $creatorColumn = null,
        private readonly bool $testMode = false,
        private readonly ?int $entityId = null,
    )
    {
        $this->onQueue('move-media');
        $this->testEntities = [];
    }

    /**
     * @throws ValidationException
     */
    public function handle(): void
    {
        $column = $this->column;
        $creatorColumn = $this->creatorColumn;
        $model = $this->model;

        $query = $model::query();
        $records = $query
            ->when($this->entityId, fn($q) => $q->where('id', $this->entityId))
            ->get();
        $this->addToJobsList($records, $column, $creatorColumn);
    }


    private function addToJobsList(Collection $records, string $column, ?string $userColumn = 'creator_by')
    {
        $pattern = '/http:\/\/(?:up|s)\.7learn\.com\/[^\s"]+|https:\/\/(?:up|s)\.7learn\.com\/[^\s"]+/';
        $testMode = $this->testMode;
        if ($testMode && in_array($records->first()->getMorphClass(), $this->testEntities)) {
            return;
        }

        $records->each(function ($record) use ($pattern, $column, $userColumn){

            $ckeditorAttachments = $record->attachments()->where('type', 'ckeditor')->get();
            if (!$ckeditorAttachments->isEmpty() && $ckeditorAttachments->every(fn($attachment) => $attachment->transfer_status === 'transferred')) {
                return;
            }

            $originalValue = $record->getOriginal($column);
            if (is_array($originalValue)) {
                $originalValue = json_encode($originalValue);
            }
            preg_match_all($pattern, $originalValue, $matches);
            $links = $matches[0];
            if (empty($links)) return;

            // Some userId is 0 and we can't use ?? operation here
            $userId = $userColumn && $record->{$userColumn} ? $record->{$userColumn} : 0;
            $attachments = collect($links)->map(function ($link) use ($record, $userColumn, $userId){
                return new MoveAttachmentCommandDTO(
                    url: trim($link),
                    userId: $userId,
                    collectionName: MediaCollectionEnum::CKEDITOR->value,
                );
            })?->filter()->toArray() ?? [];
            if (!empty($attachments)) {
                CkeditorMoveFileJob::dispatch(
                    new StoreCkeditorMultipleMediaFromUrlDTO(
                        entityId: $record->id,
                        entityType: $record->getMorphClass(),
                        column: $column,
                        attachments: new MoveAttachmentCommandCollectionDTO(...$attachments),
                        clearMedia: false
                    )
                );
            }
        });
    }

    public function tags(): array
    {
        return [
            'media-move',
            'ckeditor',
            'entity-creator:' . $this->model
        ];
    }
}
