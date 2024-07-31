<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\General\Utilities\RemoteFile;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ChapterToStreamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly ProductItem $chapter)
    {
        if ($this->chapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be chapter');
        }
    }

    public function handle()
    {
        $chapterItems = ProductItem::query()
            ->with('media', function ($query) {
                $query->where('collection_name', MediaCollectionEnum::VIDEO->value)
                    ->whereNull('stream_id')
                    ->whereNotNull('path')
                ;
            })
            ->where('parent_id', $this->chapter->id)
            ->where('type', ProductItemType::Video)
            ->get();

        $chapterItems->each(function (ProductItem $item) {
            $this->uploadItem($item);
        });

    }

    private function uploadItem(ProductItem $productItem): void
    {
        $productItem->media()->chunkById(10, function ($media) {
            foreach ($media as $item) {
                if (RemoteFile::exists($item->getFullUrl())) {
                    VideoToStreamJob::dispatch($item, $this->chapter->product);
                }
            }
        }, 'id');
    }
}
