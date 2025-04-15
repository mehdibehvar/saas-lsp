<?php

use App\Contracts\BaseOneTimeOperation;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Jobs\ProcessDemoVideosToProductItemsJob;

return new class extends BaseOneTimeOperation
{
    /**
     * Determine if the operation is being processed asyncronously.
     */
    protected bool $async = true;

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
            echo '-';
        }
    }
};
