<?php

namespace App\Console\Commands;

use App\Services\HashId\Contracts\HashIdService;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class UpdateMediaPathCommand extends Command
{
    public function __construct(
        private readonly HashIdService $hashIdService
    )
    {
        parent::__construct();
    }

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:update-path';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update media path where path column is empty.';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws ValidationException
     */
    public function handle()
    {
        $medias = Media::query()
            ->whereNull('path')
            ->get();

        $this->withProgressBar($medias, function (Media $media){
            $media->update([
                'path' => $this->hashIdService->encode($media->id) . '/' . $media->file_name
            ]);
        });
    }
}
