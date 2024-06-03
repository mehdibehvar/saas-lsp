<?php

namespace App\Console\Commands;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Media\DTOs\MoveAttachmentCommandCollectionDTO;
use App\Core\Media\DTOs\MoveAttachmentCommandDTO;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaFile;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\CMS\Entities\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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

        $hasAttachments = HasAttachment::query()
            ->select('entity_type', 'entity_id')
            ->whereNot('transfer_status', 'transferred')
            ->groupBy('entity_type', 'entity_id')
            ->get();
        $this->counts = $hasAttachments->count();

        $hasAttachments->each(function ($hasAttachment) use ($clearMedia) {
            $realModel = $this->getRealModel($hasAttachment->entity_type, $hasAttachment->entity_id);
            $attachmentsData = new MoveAttachmentCommandCollectionDTO(...$realModel?->attachments?->map(function ($attachment) use ($hasAttachment) {
                $fileSize = $this->getFileSizeFromUrl($attachment->full_url);
                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
                    return null;
                }
                $collectionName = $this->getAttachmentCollectionName($hasAttachment);
                return new MoveAttachmentCommandDTO(
                    url: $attachment->full_url,
                    title: $attachment->title,
                    userId: $attachment->created_by,
                    collectionName: $collectionName
                );
            })->filter()->toArray());

            $this->moveFiles($realModel, $attachmentsData, $clearMedia, $hasAttachment);
        });

//        $galleryImages = GalleryImage::query()->whereNotNull('attachment_id')->get();
//        $this->counts += $galleryImages->count();
//        $attachmentsData = new MoveAttachmentCommandCollectionDTO(...$galleryImages->map(function ($galleryImage) {
//            return new MoveAttachmentCommandDTO(
//                url: $galleryImage->full_url,
//                title: $galleryImage->title,
//                userId: $galleryImage->created_by
//            );
//        })->toArray());
//
//        $galleryImages->each(function ($galleryImage) use ($clearMedia, $attachmentsData) {
//            $this->moveFiles($galleryImage->id, $galleryImage->getTable(), $attachmentsData, $clearMedia);
//        });

        $this->info('Finished.');
    }

    private function getRealModel(string $entityType, int $entityId): ?\Illuminate\Database\Eloquent\Model
    {
        return EntitiesMap::getEntity($entityType, $entityId);
    }

    private function moveFiles($entity, MoveAttachmentCommandCollectionDTO $attachments, $clearMedia, HasAttachment $attachment): void
    {
        try {
            DB::beginTransaction();
            if ($attachment->transfer_status != 'transferred') {
                $this->mediaService->storeMultipleFromUrl(new StoreMultipleMediaFromUrlDTO(
                    entityId: $entity->id,
                    entityType: $entity->getMorphClass(),
                    attachments: $attachments,
                    clearMedia: $clearMedia
                ));
                $entity->attachments()->update([
                    'transfer_status' => 'transferred'
                ]);
                $this->info("$this->progress of $this->counts / entity_type: " . $entity->getMorphClass() . " & entity_id: " . $entity->id . " moved successfully.");
            } else {
                $this->info("Skipping $this->progress of $this->counts / entity_type: " . $entity->getMorphClass() . " & entity_id: " . $entity->id . " because it's already transferred.");
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $entity->attachments()->update([
                'transfer_status' => 'failed'
            ]);
            $message = "$this->progress of $this->counts / entity_type: " . $entity->getMorphClass() . " & entity_id: " . $entity->id . " with error ====> " . $e->getMessage();
            logger()->channel('media')->error($message);
            $this->error($message);
        }

        $this->progress++;
    }

    private function getAttachmentCollectionName(HasAttachment $hasAttachment): ?string
    {
        $attachment = $hasAttachment->attachment;
        return null;
    }

    function getFileSizeFromUrl($url) {
        $headers = get_headers($url, true);
        if (isset($headers['Content-Length'])) {
            return $headers['Content-Length'];
        }
        return null;
    }
}
