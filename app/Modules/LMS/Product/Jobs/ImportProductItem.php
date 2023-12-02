<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Enums\AttachmentType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportProductItem implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        private readonly array       $video,
        private readonly Product     $product,
        private readonly ProductItem $parent,
        private readonly int         $creator_id,
        private readonly int         $order = 0,
    )
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $videoTitle = str_replace(['-480p', '-720p', '-1080p', '.mp4'], '', $this->video['title']);
        $this->productItem = ProductItem::query()->firstOrCreate([
            'product_id' => $this->product->id,
            'parent_id' => $this->parent->id,
            'type' => ProductItemType::Video,
            'title' => $videoTitle,
        ], [
            'order' => $this->order,
            'creator_id' => $this->creator_id,
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->productItem->attachments()->firstOrCreate([
            'type' => AttachmentType::MAIN_VIDEO,
            'title' => sprintf('ویدیوی اصلی برای %s برای دوره %s', $videoTitle, $this->product->title),
            'stream_service' => config('services.video_streaming.provider'),
            'stream_id' => $this->video['id'],
        ], [
            'url' => $this->video['download_url'],
            'duration' => $this->video['duration'],
            'size' => $this->video['size'] ?? 0,
            'created_by' => $this->creator_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        UpdateVideoDurationJob::dispatch($this->productItem);
    }
}
