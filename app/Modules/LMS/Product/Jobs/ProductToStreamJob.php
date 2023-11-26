<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProductToStreamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly Product $product)
    {
    }

    public function handle()
    {
        $this->product
            ->items()
            ->where('type', ProductItemType::Chapter)
            ->chunkById(10, function ($chapters) {
                foreach ($chapters as $chapter) {
                    ChapterToStreamJob::dispatch($chapter);
                }
            });
    }
}
