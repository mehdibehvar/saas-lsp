<?php

use App\Modules\HR\Shared\Services\EmployeeService;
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
        \Spatie\MediaLibrary\MediaCollections\Models\Media::query()
            ->where([
                'model_type' => (new \App\Modules\LMS\Product\Entities\ProductItem())->getMorphClass(),
                'collection_name' => \App\Core\Media\Enums\MediaCollectionEnum::DOCUMENTS->value,
            ])->update([
                'collection_name' => \App\Core\Media\Enums\MediaCollectionEnum::ATTACHMENTS->value,
            ]);

        \Spatie\MediaLibrary\MediaCollections\Models\Media::query()
            ->where([
                'model_type' => (new \App\Modules\CMS\Entities\Hook())->getMorphClass(),
                'collection_name' => \App\Core\Media\Enums\MediaCollectionEnum::DOCUMENT->value,
            ])->update([
                'collection_name' => \App\Core\Media\Enums\MediaCollectionEnum::ATTACHMENT->value,
            ]);
    }
};
