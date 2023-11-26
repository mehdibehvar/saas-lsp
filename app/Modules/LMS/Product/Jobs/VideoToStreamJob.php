<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class VideoToStreamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private VideoStream $videoStream;

    public function __construct(private readonly Attachment $attachment, private readonly Product $product)
    {
        $this->videoStream = new VideoStream();
    }

    public function handle()
    {
        $response = $this->videoStream->createVideo(
            $this->product->stream_id,
            $this->attachment->title,
            Storage::url($this->attachment->url)
        );

        return $this->attachment
            ->update([
                'stream_id' => ($response['response']['media_id'] ?? null),
                'stream_service' => $this->product->stream_service,
            ]);
    }
}
