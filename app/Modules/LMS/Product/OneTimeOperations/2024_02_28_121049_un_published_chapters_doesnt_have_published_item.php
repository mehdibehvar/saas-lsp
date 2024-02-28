<?php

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
        \App\Modules\LMS\Product\Entities\ProductItem::query()
            ->whereNotNull('published_at')
            ->whereNull('parent_id')
            ->where('type', \App\Modules\LMS\Product\Enums\ProductItemType::Chapter)
            ->withCount(['publishedItems'])
            ->chunkById(10, function ($chapters) {
                foreach ($chapters as $chapter) {
                    if ($chapter->published_items_count === 0) {
                        $chapter->update(['published_at' => null]);
                    }
                }
            });
    }
};
