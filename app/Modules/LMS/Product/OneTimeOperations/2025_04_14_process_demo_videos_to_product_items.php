<?php

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Jobs\ProcessDemoVideosToProductItemsJob;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asyncronously.
     */
    protected bool $async = false;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'product-demo-videos';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        $products = Product::query()
            ->whereHas('demoItems')
            ->with('demoItems')
            ->get();

        foreach ($products as $product) {
            if ($product->demoItems->isEmpty()) {
                continue;
            }

            ProcessDemoVideosToProductItemsJob::dispatch($product);
        }
    }
};
