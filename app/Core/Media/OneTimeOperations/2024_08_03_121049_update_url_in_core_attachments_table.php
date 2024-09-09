<?php

use App\Core\Attachment\Entities\Attachment;
use Illuminate\Support\Str;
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
        $attachments = Attachment::query()
            ->where('url', 'LIKE', '%https%3A//%')
            ->get();

        $attachments->each(function ($attachment){
            $url = Str::replace('https%3A//', 'https://', $attachment->url);

            Attachment::query()
                ->where('id', $attachment->id)
                ->update([
                    'url' => $url
                ]);
        });
    }
};
