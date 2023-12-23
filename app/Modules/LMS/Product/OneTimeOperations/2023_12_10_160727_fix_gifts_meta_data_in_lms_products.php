<?php

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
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
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        Product::query()->chunkById(100, function ($products) {
            foreach ($products as $product) {
                $gifts = $product->gift_products;

                if(empty($gifts)){
                    continue;
                }
                if (!isset($gifts['products']) && !isset($gifts['product_item'])) {
                    $gifts = $this->convertGiftIdsArray($gifts);
                    $product->update([
                        'gift_products' => $gifts,
                    ]);
                    continue;
                }

                if (isset($gifts['product_item'])) {
                    $gifts['product_items'] = $gifts['product_item'];
                    unset($gifts['product_item']);
                    $product->update([
                        'gift_products' => $gifts,
                    ]);
                }
            }
        });
    }

    private function convertGiftIdsArray(array $gifts)
    {
        $newGiftStructure = [];
        foreach ($gifts as $giftId) {
            $product = Product::find($giftId);
            $productItem = ProductItem::query()->where('id', $giftId)->first();

            if($product && $productItem->type != \App\Modules\LMS\Product\Enums\ProductItemType::Chapter){
                $newGiftStructure['products'][] = "$product->id";
                continue;
            }

            if($productItem){
                $newGiftStructure['product_items'][] = "$productItem->id";
            }
        }

        return $newGiftStructure;
    }
};
