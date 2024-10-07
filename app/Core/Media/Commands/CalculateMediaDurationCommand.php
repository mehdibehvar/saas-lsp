<?php

namespace App\Core\Media\Commands;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Utilities\MediaFile;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Jobs\UpdateVideoDurationJob;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class CalculateMediaDurationCommand extends Command
{
    private array $failedUrls = [];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:calculate-duration {--entityType=} {--column=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate video durations';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws ValidationException
     */
    public function handle()
    {
        $media = MediaLibrary::query()
            ->whereIn('collection_name', [
                MediaCollectionEnum::VIDEOS->value,
                MediaCollectionEnum::VIDEO->value
            ])
            ->where('custom_properties->duration', 0)
            ->orderByDesc('id')
            ->get();

        $this->withProgressBar($media, function (MediaLibrary $mediaRecord) {
            $metaData = MediaFile::getVideoMetaDataFromUrlUsingFFPROBE($mediaRecord->full_path_url);
            if ($metaData['duration'] === 0) {
                $this->failedUrls[] = $mediaRecord->full_path_url;
            }
            $mediaRecord->custom_properties = $metaData;
            $mediaRecord->save();

            if ($mediaRecord->model_type === (new ProductItem())->getMorphClass() && $mediaRecord->model) {
                UpdateVideoDurationJob::dispatch($mediaRecord->model);
            }
        });

        dump($this->failedUrls);
    }
}
