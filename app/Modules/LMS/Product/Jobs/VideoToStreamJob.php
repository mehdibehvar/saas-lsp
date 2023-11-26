<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Entities\Attachment;
use App\Modules\LMS\Product\DTOs\VideoToStreamDTO;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class VideoToStreamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private VideoToStreamDTO $createVideoInStreamServiceDTO)
    {
    }

    public function handle()
    {
        $response = $this->createVideoInStreamServiceDTO->getVideoStream()->createVideo(
            $this->createVideoInStreamServiceDTO->getProduct()->stream_id,
            $this->createVideoInStreamServiceDTO->getAttachmentTitle(),
            $this->createVideoInStreamServiceDTO->getAttachmentFullUrl()
        );

        return Attachment::query()
            ->where('id', $this->createVideoInStreamServiceDTO->getAttachmentId())
            ->update([
                'stream_id' => ($response['response']['media_id'] ?? null),
                'stream_service' => $this->createVideoInStreamServiceDTO->getProduct()->stream_service,
            ]);
    }
}
