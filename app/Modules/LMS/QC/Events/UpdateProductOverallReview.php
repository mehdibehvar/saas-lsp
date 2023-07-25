<?php

namespace App\Modules\LMS\QC\Events;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\QC\Entities\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateProductOverallReview implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private ProductItem $productItem)
    {
    }


    public function handle(): void
    {
        $product = Product::find($this->productItem->product_id);

        $reviewRate = Review::query()->whereIn('item_id',
            $product->items()->pluck('id')->toArray()
        )->avg('rate');

        $product->overall_review = $reviewRate;
        $product->save();
    }
}
