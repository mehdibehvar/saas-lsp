<?php

namespace App\Console\Commands;

use App\Core\Attachment\Entities\HasAttachment;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaFile;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\CMS\Entities\Post;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class MoveFilesFromAttachmentToMediaCommand extends Command
{
    private int $progress = 1;
    private int $counts = 0;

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
    protected $signature = 'media:move-files-from-attachment {--clearMedia=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move files from attachment to media table.';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws ValidationException
     */
    public function handle()
    {
        $this->info('Moving files from attachment to media table...');
        $clearMedia = !($this->option('clearMedia') === 'false');

        $hasAttachments = HasAttachment::query()->select('entity_type', 'entity_id')->groupBy('entity_type', 'entity_id')->get();
        $this->counts = $hasAttachments->count();

        $hasAttachments->each(function ($hasAttachment) use ($clearMedia) {
            $realModel = $this->getRealModel($hasAttachment->entity_type, $hasAttachment->entity_id);
            $fileUrls = $realModel?->attachments?->map(function ($attachment) {
                return $attachment->full_url;
            })->toArray() ?? [];

            $this->moveFiles($hasAttachment->entity_id, $hasAttachment->entity_type, $fileUrls, $clearMedia);
        });

        $galleryImages = GalleryImage::query()->whereNotNull('attachment_id')->get();
        $this->counts += $galleryImages->count();
        $fileUrls = $galleryImages->map(function ($galleryImage) {
            return $galleryImage->attachment->full_url;
        })->toArray();

        $galleryImages->each(function ($galleryImage) use ($clearMedia, $fileUrls) {
            $this->moveFiles($galleryImage->id, $galleryImage->getTable(), $fileUrls, $clearMedia);
        });

        $this->info('Finished.');
    }

    private function getRealModel(string $entityType, int $entityId): ?\Illuminate\Database\Eloquent\Model
    {
        return EntitiesMap::getEntity($entityType, $entityId);
    }

    private function moveFiles($entityId, $entityType, $fileUrls, $clearMedia): void
    {
        try {
            $this->mediaService->storeMultipleFromUrl(new StoreMultipleMediaFromUrlDTO(
                entityId: $entityId,
                entityType: $entityType,
                fileUrls: $fileUrls,
                clearMedia: $clearMedia
            ));
            $this->info("$this->progress of $this->counts / entity_type: " . $entityType . " & entity_id: " . $entityId . " moved successfully.");

        } catch (\Exception $e) {
            $message = "$this->progress of $this->counts / entity_type: " . $entityType . " & entity_id: " . $entityId . " with error ====> " . $e->getMessage();
            logger()->error($message);
            $this->error($message);
        }

        $this->progress++;
    }
}
