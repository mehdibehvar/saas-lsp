<?php

namespace App\Core\Media\Commands;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Brand\Entities\Brand;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Media\DTOs\MoveAttachmentCommandCollectionDTO;
use App\Core\Media\DTOs\MoveAttachmentCommandDTO;
use App\Core\Media\DTOs\StoreCkeditorMultipleMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Core\Media\Jobs\CkeditorMoveFileJob;
use App\Core\Media\Jobs\MoveFileFromOldStorageJob;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaFile;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\User\Entities\Resume;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\HLMS\Entities\Section;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Jobs\UpdateVideoDurationJob;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Shop\Entities\OrderLog;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CalculateMediaDurationCommand extends Command
{
    private int $progress = 1;

    private array $failedUrls = [];

    public function __construct(
        private readonly MediaService $mediaService
    )
    {
        parent::__construct();
    }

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
            $metaData = MediaFile::getVideoOrAudioMetaDataFromUrlUsingFFPROBE($mediaRecord->full_path_url);
            if ($metaData['duration'] === 0) {
                $this->failedUrls[] = $mediaRecord->full_path_url;
                dump($this->failedUrls);
            }
            $mediaRecord->custom_properties = $metaData;
            $mediaRecord->save();

            if ($mediaRecord->model_type === (new ProductItem())->getMorphClass() && $mediaRecord->model) {
                UpdateVideoDurationJob::dispatch($mediaRecord->model);
            }
        });
    }
}
