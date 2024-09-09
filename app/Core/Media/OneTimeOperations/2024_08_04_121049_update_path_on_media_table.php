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
        $media = \Spatie\MediaLibrary\MediaCollections\Models\Media::query()
            ->whereNull('path')
            ->get();

        /** @var \App\Services\HashId\Contracts\HashIdService $hashService */
        $hashService = resolve(\App\Services\HashId\Contracts\HashIdService::class);
        $media->each(function ($mediaRecord) use ($hashService) {
            $mediaRecord->path = $hashService->encode($mediaRecord->id) . '/' . $mediaRecord->file_name;
            $mediaRecord->save();
        });
    }
};
