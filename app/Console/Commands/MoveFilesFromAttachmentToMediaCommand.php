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
use App\Modules\LMS\Product\Entities\Product;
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

//        $hasAttachments = HasAttachment::query()
//            ->select('entity_type', 'entity_id')
//            ->whereNot('transfer_status', 'transferred')
//            ->groupBy('entity_type', 'entity_id')
//            ->get();
//        $this->counts = $hasAttachments->count();
//
//        $hasAttachments->each(function ($hasAttachment) use ($clearMedia) {
//            $realModel = $this->getRealModel($hasAttachment->entity_type, $hasAttachment->entity_id);
//            $attachmentsData = new MoveAttachmentCommandCollectionDTO(...$realModel?->attachments?->map(function ($attachment) use ($hasAttachment) {
//                $fileSize = $this->getFileSizeFromUrl($attachment->full_url);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
//                $collectionName = $this->getAttachmentCollectionName($hasAttachment);
//                return new MoveAttachmentCommandDTO(
//                    url: $attachment->full_url,
//                    title: $attachment->title,
//                    userId: $attachment->created_by,
//                    collectionName: $collectionName
//                );
//            })->filter()->toArray());
//
//            $this->moveFiles($realModel, $attachmentsData, $clearMedia, $hasAttachment);
//        });

        $lmsProducts = Product::query()->whereNotNull('meta')->get();
        $this->counts += $lmsProducts->count();
        $lmsProducts->each(function ($lmsProduct) use ($clearMedia) {
            $attachments = [];

            // Catalogue
            if (!empty($lmsProduct->catalogue_url)) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->catalogue_url);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }

                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $lmsProduct->catalogue_url,
                    title: $lmsProduct->catalogue_url_title,
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::DOCUMENT->value
                );
            }

            // Intro video
            if (!empty($lmsProduct->intro_video)) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->intro_video);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $lmsProduct->intro_video,
                    title: $lmsProduct->intro_video_title,
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::VIDEO->value
                );
            }

            // Banner
            if (!empty($lmsProduct->banner_url)) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->banner_url);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $lmsProduct->banner_url,
                    title: $lmsProduct->banner_url_title,
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::BANNER->value
                );
            }

            // Icon single color
            if (!empty($lmsProduct->icon_single_color)) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->icon_single_color);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $lmsProduct->icon_single_color,
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::ICON->value
                );
            }

            // Icon multi color
            if (!empty($lmsProduct->icon_multi_color)) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->icon_multi_color);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $lmsProduct->icon_multi_color,
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::ICON_MULTIPLE_COLOR->value
                );
            }
            $attachmentsData = new MoveAttachmentCommandCollectionDTO(...array_filter($attachments));
            $this->moveLMSProductFiles($lmsProduct, $attachmentsData, $clearMedia);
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

    private function moveLMSProductFiles(Product $product, MoveAttachmentCommandCollectionDTO $attachments, $clearMedia): void
    {
        $productMeta = $product->meta;

        try {
            DB::beginTransaction();
            if (!isset($product->meta['transfer_status']) || $product->meta['transfer_status'] != 'transferred') {
                $this->mediaService->storeMultipleFromUrl(new StoreMultipleMediaFromUrlDTO(
                    entityId: $product->id,
                    entityType: $product->getMorphClass(),
                    attachments: $attachments,
                    clearMedia: $clearMedia
                ));
                $productMeta['transfer_status'] = 'transferred';
                $product->meta = $productMeta;
                $product->save();
                $this->info("$this->progress of $this->counts / entity_type: " . $product->getMorphClass() . " & entity_id: " . $product->id . " moved successfully.");
            } else {
                $this->info("Skipping $this->progress of $this->counts / entity_type: " . $product->getMorphClass() . " & entity_id: " . $product->id . " because it's already transferred.");
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $productMeta['transfer_status'] = 'failed';
            $product->meta = $productMeta;
            $product->save();
            $message = "$this->progress of $this->counts / entity_type: " . $product->getMorphClass() . " & entity_id: " . $product->id . " with error ====> " . $e->getMessage();
            logger()->channel('media')->error($message);
            $this->error($message);
        }

        $this->progress++;
    }

    private function getAttachmentCollectionName(HasAttachment $hasAttachment): ?string
    {
        $attachment = $hasAttachment->attachment;
        if ($hasAttachment->entity_type == 'users') {
            return MediaCollectionEnum::AVATAR->value;
        }
        if (in_array($hasAttachment->entity_type, ['support_topics', 'support_replies'])) {
            return MediaCollectionEnum::SUPPORT->value;
        }
        if (in_array($hasAttachment->entity_type, ['support_communities'])) {
            return MediaCollectionEnum::ICON->value;
        }
        if (in_array($hasAttachment->entity_type, ['quiz_answers'])) {
            return MediaCollectionEnum::DOCUMENT->value;
        }
        if (in_array($hasAttachment->entity_type, ['gamification_units'])) {
            return MediaCollectionEnum::LOGO->value;
        }
        if (($hasAttachment->entity_type == 'cms_hooks' && $attachment->payload['type'] == 'banner')) {
            return MediaCollectionEnum::BANNER->value;
        }
        if (($hasAttachment->entity_type == 'cms_hooks' && $attachment->payload['type'] == 'file')) {
            return MediaCollectionEnum::DOCUMENT->value;
        }
        if (($hasAttachment->entity_type == 'cms_posts' && $attachment->type == 'thumbnail')) {
            return MediaCollectionEnum::IMAGE->value;
        }
        if (($hasAttachment->entity_type == 'lms_product_items' && $attachment->type == 'main_video')) {
            return MediaCollectionEnum::VIDEO->value;
        }
        if (($hasAttachment->entity_type == 'lms_product_items' && $attachment->type == 'thumbnail')) {
            return MediaCollectionEnum::IMAGE->value;
        }
        if (($hasAttachment->entity_type == 'lms_product_items' && $attachment->type == 'attachment')) {
            return MediaCollectionEnum::DOCUMENTS->value;
        }
        if (($hasAttachment->entity_type == 'lms_product_items' && $attachment->type == 'voice')) {
            return MediaCollectionEnum::AUDIO->value;
        }
        return MediaCollectionEnum::DEFAULT->value;
    }

    function getFileSizeFromUrl($url)
    {
        $headers = get_headers($url, true);
        if (isset($headers['Content-Length'])) {
            return $headers['Content-Length'];
        }
        return null;
    }
}
