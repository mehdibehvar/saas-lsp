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

use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaTimeLogger;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Models\Contracts\BaseModelContract;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class UploadToStreamServiceJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private ?VideoStream $videoStream;

    private ?string $streamSetting;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly BaseModelContract $entity,
        private readonly MediaEntityContract $media
    )
    {
        $this->onQueue('upload-to-stream');

        $this->streamSetting = (
            !config('services.video_streaming.api_key')
            || !config('services.video_streaming.provider')
        ) ? null : config('services.video_streaming.provider');
        $this->videoStream = $this->initVideoStream();
    }

    /**
     * @throws ProductItemApplicationException
     */
    public function handle(): void
    {
        $uploadTimer = MediaTimeLogger::init()->start('upload-to-stream');
        if ($this->entity instanceof ProductItem) {
            $product = $this->entity->product;
            $response = $this->videoStream->createVideo($product->stream_id, $this->media->title, $this->media->full_path_url);
            if(!$response->isSuccessful()){
                throw ProductItemApplicationException::streamingFileAttachmentNotCreated();
            }
            $media = $this->media;
            $media->stream_id      = $response->getVideoId();
            $media->stream_service = $product->stream_service;
            $media->save();
        }
        $uploadTimer->finish();
    }

    private function initVideoStream(): ?VideoStream
    {
        try {
            return $this->streamSetting ? new VideoStream() : null;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }

        return null;
    }

    public function failed($exception = null)
    {
        logger()->channel('media')->error($exception);
    }

    public function tags(): array
    {
        return [
            'upload-to-stream',
            'entity-type:' . $this->entity->getMorphClass(),
            'entity-id:' . $this->entity->id,
            'media-id:' . $this->media->id
        ];
    }
}
