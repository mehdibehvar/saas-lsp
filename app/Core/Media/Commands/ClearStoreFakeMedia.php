<?php

namespace App\Core\Media\Commands;

use App\Core\Media\Entities\File;
use App\Core\Media\Services\Contracts\MediaService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ClearStoreFakeMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:clear-store-fake';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear store fake media';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws ValidationException
     */
    public function handle()
    {
        /** @var MediaService $mediaService */
        $mediaService = resolve(MediaService::class);
        $clearStoreFakeTime = config('media.clear_store_fake_time');

        $files = File::query()
            ->with('media')
            ->where('created_at', '<', Carbon::now()->subMinutes($clearStoreFakeTime))
            ->get();

        $files->each(function (File $file) use ($mediaService, $clearStoreFakeTime) {
            $file->getMedia('*')->each(function (Media $media) use ($mediaService, $clearStoreFakeTime) {
                if ($media->created_at->diffInMinutes(Carbon::now()) < $clearStoreFakeTime) {
                    return;
                }
                $mediaService->delete($media->uuid);
            });

            if ($file->getMedia('*')->isEmpty()) {
                $file->delete();
            }
        });
    }
}
