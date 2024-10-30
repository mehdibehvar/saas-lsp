<?php

namespace App\Core\Media\Commands;

use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Media\DTOs\MoveAttachmentCommandCollectionDTO;
use App\Core\Media\DTOs\MoveAttachmentCommandDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Core\Media\Enums\MediaTypeEnum;
use App\Core\Media\Jobs\MoveFileFromOldStorageJob;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Community;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MoveFilesFromAttachmentToMediaCommand extends Command
{
    private int $progress = 1;
    private int $counts = 0;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:move-files-from-attachment {--entityType=} {--entityId=} {--testMode}';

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
//        $clearMedia = !($this->option('clearMedia') === 'false');
        $entityType = $this->option('entityType');
        $entityId = $this->option('entityId');
        $testMode = $this->option('testMode');
        $addedEntities = [];

        $this->handleEntitiesWithoutAttachment($entityType, $entityId);

        HasAttachment::query()
            ->whereDoesntHave('attachment')
            ->orWhereDoesntHave('entity')
            ->update([
                'transfer_status' => 'deleted'
            ]);

        $hasAttachments = HasAttachment::query()
            ->select('entity_type', 'entity_id')
            ->whereDoesntHave('media')
            ->whereHas('attachment')
            ->where(function ($query) {
                $query->whereNotIn('transfer_status', ['transferred', 'pending', 'skipped', 'deleted'])
                    ->orWhereNull('transfer_status');
            })
            ->when($entityType, function ($query, $entityType) {
                return $query->where('entity_type', $entityType);
            })
            ->when($entityId, function ($query, $entityId) {
                return $query->where('entity_id', $entityId);
            })
            ->groupBy('entity_type', 'entity_id')
            ->get();

        $this->counts = $hasAttachments->count();

        $hasAttachments->each(function ($hasAttachment) use ($testMode, &$addedEntities) {
            $realModel = $this->getRealModel($hasAttachment->entity_type, $hasAttachment->entity_id);
            $attachmentsArray = $realModel?->attachments()
                ->whereDoesntHave('media')
                ->get()
                ->map(function ($attachment) use ($hasAttachment, $testMode, &$addedEntities) {
                    if ($hasAttachment->entity_type == 'cms_posts' && $attachment->type->value == 'attachment') {
                        HasAttachment::query()->where('attachment_id', $attachment->id)->update([
                            'transfer_status' => 'skipped'
                        ]);
                        return null;
                    }

                    $collectionName = $this->getAttachmentCollectionName($hasAttachment, $attachment);

                    if ($testMode) {
                        if (in_array($hasAttachment->entity_type . '-' . $collectionName, $addedEntities)) {
                            return null;
                        }
                        $fileSize = $this->getFileSizeFromUrl($attachment->full_url);
                        if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
                            return null;
                        }
                        $addedEntities[] = $hasAttachment->entity_type . '-' . $collectionName;
                    }

                    $status = isset($attachment->payload['status']) && $attachment->payload['status'] == false ? MediaStatusEnum::INACTIVE->value : MediaStatusEnum::ACTIVE->value;
                    return new MoveAttachmentCommandDTO(
                        url: $this->getValidFullUrl($attachment->url),
                        title: $attachment->title,
                        userId: $attachment->created_by,
                        collectionName: $collectionName,
                        status: $status,
                        streamId: $attachment->stream_id,
                        streamService: $attachment->stream_service,
                        attachmentId: $attachment->id
                    );
                })?->filter()->toArray() ?? [];
            if (!empty($attachmentsArray)) {
                $attachmentsData = new MoveAttachmentCommandCollectionDTO(...$attachmentsArray);
                $this->moveFiles($realModel, $attachmentsData, $hasAttachment);
            } else {
                $this->info("Skipping $this->progress of $this->counts / entity_type: " . $hasAttachment->entity_type . " & entity_id: " . $hasAttachment->entity_id . " because of empty attachments.");
                $this->progress++;
            }
        });

        if ($entityType && $entityType !== 'lms_products') {
            $this->info('Finished.');
            return 1;
        }
        $lmsProducts = Product::query()
            ->whereNotNull('meta')
            ->when($entityId, function ($query, $entityId) use ($entityType) {
                if ($entityType === 'lms_products' && $entityId !== null) {
                    return $query->where('id', $entityId);
                }
                return $query;
            })
            ->get();
        $this->counts += $lmsProducts->count();
        $lmsProducts->each(function ($lmsProduct) use ($testMode, &$addedEntities) {
            $attachments = [];
            $lmsProductMeta = $lmsProduct->meta;

            // Catalogue
            if (isset($lmsProduct->meta['catalogue_url']) && !empty($lmsProduct->meta['catalogue_url']) && !isset($lmsProductMeta['media_id']['catalogue'])) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->catalogue_url);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }

                if ($testMode) {
                    if (in_array('lms_products-' . MediaCollectionEnum::DOCUMENT->value, $addedEntities)) {
                        return null;
                    }
                    $addedEntities[] = 'lms_products-' . MediaCollectionEnum::DOCUMENT->value;
                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $this->getValidFullUrl($lmsProduct->meta['catalogue_url']['url']),
                    title: $lmsProduct->meta['catalogue_url']['title'] ?? '',
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::DOCUMENT->value
                );
            }

            // Intro video
            if (isset($lmsProduct->meta['intro_video']) && !empty($lmsProduct->meta['intro_video']) && !isset($lmsProductMeta['media_id']['intro_video'])) {
                if ($testMode) {
                    $fileSize = $this->getFileSizeFromUrl($lmsProduct->meta['intro_video']['url']);
                    if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
                        return null;
                    }
                    if (in_array('lms_products-' . MediaCollectionEnum::VIDEO->value, $addedEntities)) {
                        return null;
                    }
                    $addedEntities[] = 'lms_products-' . MediaCollectionEnum::VIDEO->value;
                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $this->getValidFullUrl($lmsProduct->meta['intro_video']['url']),
                    title: $lmsProduct->meta['intro_video']['title'] ?? '',
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::VIDEO->value
                );
            }

            // Banner
            if (isset($lmsProduct->meta['banner_url']) && !empty($lmsProduct->meta['banner_url']) && !isset($lmsProductMeta['media_id']['banner'])) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->banner_url);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
                if ($testMode) {
                    if (in_array('lms_products-' . MediaCollectionEnum::BANNER->value, $addedEntities)) {
                        return null;
                    }
                    $addedEntities[] = 'lms_products-' . MediaCollectionEnum::BANNER->value;
                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $this->getValidFullUrl($lmsProduct->meta['banner_url']['url']),
                    title: $lmsProduct->meta['banner_url']['title'] ?? '',
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::BANNER->value
                );
            }

            // Icon single color
            if (isset($lmsProduct->meta['icon_single_color']) && !isset($lmsProductMeta['media_id']['icon_single_color'])) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->icon_single_color);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
                if ($testMode) {
                    if (in_array('lms_products-' . MediaCollectionEnum::ICON->value, $addedEntities)) {
                        return null;
                    }
                    $addedEntities[] = 'lms_products-' . MediaCollectionEnum::ICON->value;
                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $this->getValidFullUrl($lmsProduct->meta['icon_single_color']),
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::ICON->value
                );
            }

            // Icon multi color
            if (isset($lmsProduct->meta['icon_multi_color']) && !isset($lmsProductMeta['media_id']['icon_multi_color'])) {
//                $fileSize = $this->getFileSizeFromUrl($lmsProduct->icon_multi_color);
//                if ($fileSize === null || $fileSize > 1024 * 1024 * 10) {
//                    return null;
//                }
                if ($testMode) {
                    if (in_array('lms_products-' . MediaCollectionEnum::ICON_MULTIPLE_COLOR->value, $addedEntities)) {
                        return null;
                    }
                    $addedEntities[] = 'lms_products-' . MediaCollectionEnum::ICON_MULTIPLE_COLOR->value;
                }
                $attachments[] = new MoveAttachmentCommandDTO(
                    url: $this->getValidFullUrl($lmsProduct->meta['icon_multi_color']),
                    userId: $lmsProduct->creator_id,
                    collectionName: MediaCollectionEnum::ICON_MULTIPLE_COLOR->value
                );
            }
            $attachmentsData = new MoveAttachmentCommandCollectionDTO(...array_filter($attachments));
            $this->moveLMSProductFiles($lmsProduct, $attachmentsData);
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
//        $galleryImages->each(function ($galleryImage) use ($attachmentsData) {
//            $this->moveFiles($galleryImage->id, $galleryImage->getTable(), $attachmentsData);
//        });

        $this->info('Finished.');
    }

    private function getRealModel(string $entityType, int $entityId): ?\Illuminate\Database\Eloquent\Model
    {
        return EntitiesMap::getEntity($entityType, $entityId);
    }

    private function moveFiles($entity, MoveAttachmentCommandCollectionDTO $attachments, HasAttachment $attachment): void
    {
        try {
            DB::beginTransaction();
            if (!in_array($attachment->transfer_status, ['transferred', 'pending', 'skipped', 'deleted'], true)) {
                MoveFileFromOldStorageJob::dispatch(
                    new StoreMultipleMediaFromUrlDTO(
                        entityId: $entity->id,
                        entityType: $entity->getMorphClass(),
                        attachments: $attachments
                    )
                );

                $entity->attachments()->update([
                    'transfer_status' => 'pending'
                ]);
                $this->info("$this->progress of $this->counts / entity_type: " . $entity->getMorphClass() . " & entity_id: " . $entity->id . " job created successfully.");
            } else {
                $this->info("Skipping $this->progress of $this->counts / entity_type: " . $entity->getMorphClass() . " & entity_id: " . $entity->id . " because it's already transferred.");
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
            $entity->attachments()->update([
                'transfer_status' => 'failed'
            ]);
            $message = "$this->progress of $this->counts / entity_type: " . $entity->getMorphClass() . " & entity_id: " . $entity->id . " with error ====> " . $e->getMessage();
            logger()->channel('media')->error($message);
            $this->error($message);
        }

        $this->progress++;
    }

    private function moveLMSProductFiles(Product $product, MoveAttachmentCommandCollectionDTO $attachments): void
    {
        $productMeta = $product->meta;

        try {
            DB::beginTransaction();
            if (!isset($product->meta['transfer_status']) || !in_array($product->meta['transfer_status'], ['transferred', 'pending', 'skipped', 'deleted'], true)) {
                MoveFileFromOldStorageJob::dispatch(
                    new StoreMultipleMediaFromUrlDTO(
                        entityId: $product->id,
                        entityType: $product->getMorphClass(),
                        attachments: $attachments,
                        updateEntityTable: true
                    )
                );
                $productMeta['transfer_status'] = 'pending';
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

    private function getAttachmentCollectionName($hasAttachment, $attachment): ?string
    {
        $attachmentPayload = [];
        if ($attachment->payload && is_array($attachment->payload)) {
            $attachmentPayload = $attachment->payload;
        } elseif ($attachment->payload && is_string($attachment->payload)) {
            $attachmentPayload = json_decode($attachment->payload, true);
        }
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
        if ($hasAttachment->entity_type == 'cms_hooks' && !isset($attachmentPayload['type'])) {
            if (MimeTypeManager::getMediaType($this->getValidFullUrl($attachment->url)) === MediaTypeEnum::IMAGE) {
                return MediaCollectionEnum::BANNER->value;
            }
            return MediaCollectionEnum::ATTACHMENT->value;
        }
        if ($hasAttachment->entity_type == 'cms_hooks' && $attachmentPayload['type'] == 'banner') {
            return MediaCollectionEnum::BANNER->value;
        }
        if ($hasAttachment->entity_type == 'cms_hooks' && $attachmentPayload['type'] == 'file') {
            return MediaCollectionEnum::ATTACHMENT->value;
        }
        if ($hasAttachment->entity_type == 'cms_posts' && $attachment && $attachment->type->value == 'thumbnail') {
            return MediaCollectionEnum::IMAGE->value;
        }
        if ($hasAttachment->entity_type == 'cms_posts'
            && $attachmentPayload['is_gallery_item']
        ) {
            return MediaCollectionEnum::GALLERY->value;
        }
        if ($hasAttachment->entity_type == 'cms_posts'
            && !$attachmentPayload['is_gallery_item']
        ) {
            return MediaCollectionEnum::MEDIA->value;
        }
        if ($hasAttachment->entity_type == 'lms_product_items' && $attachment && $attachment->type->value == 'main_video') {
            return MediaCollectionEnum::VIDEO->value;
        }
        if ($hasAttachment->entity_type == 'lms_product_items' && $attachment && $attachment->type->value == 'thumbnail') {
            return MediaCollectionEnum::IMAGE->value;
        }
        if ($hasAttachment->entity_type == 'lms_product_items' && $attachment && $attachment->type->value == 'attachment') {
            return MediaCollectionEnum::DOCUMENTS->value;
        }
        if ($hasAttachment->entity_type == 'lms_product_items' && $attachment && $attachment->type->value == 'voice') {
            return MediaCollectionEnum::AUDIO->value;
        }
        if ($hasAttachment->entity_type == 'lms_products' && $attachment && $attachment->type->value == 'attachment') {
            return MediaCollectionEnum::DOCUMENTS->value;
        }
        if ($hasAttachment->entity_type == 'core_personas' && $attachment && $attachment->type->value == 'attachment') {
            return MediaCollectionEnum::IMAGE->value;
        }
        return MediaCollectionEnum::DEFAULT->value;
    }

    private function getValidFullUrl(string $url): string
    {
        // Some url in core_attachments database encoded more than 2 times, we need to get raw url and then encode it
        while ($this->isUrlEncoded($url)) {
            $url = urldecode($url);
        }

        if (is_valid_url($url) || isset(parse_url($url)['scheme'])) {
            $validUrl = $url;
        } else {
            $validUrl = rtrim(config('filesystems.disks.uploader.url'), '/') . '/' . ltrim($url, '/');
        }

        $urlEncoded = urlencode($validUrl);

        return str_replace(['%3A', '%2F'], [':', '/'], $urlEncoded);
    }

    private function isUrlEncoded($string): bool
    {
        // Decode the string
        $decoded = urldecode($string);

        // Check if the string changes after decoding
        return $string !== $decoded || rawurlencode($decoded) === $string;
    }

    private function handleEntitiesWithoutAttachment($entityType, $entityId)
    {
        $uploaderBaseUrl = config('filesystems.disks.uploader.url');
        $defaultUser = User::query()->whereHas('employee.position', function ($query) {
            $query->where('name_en', 'platform_owner');
        })->first();

        $cmsPosts = Post::query()
            ->whereNotNull('thumbnail')
            ->when($entityId, function ($query, $entityId) use ($entityType) {
                if ($entityType === 'cms_posts' && $entityId !== null) {
                    return $query->where('id', $entityId);
                }
                return $query;
            })
            ->whereDoesntHave('media', function ($query) {
                $query->where('collection_name', MediaCollectionEnum::IMAGE->value);
            })
            ->with('user')
            ->get();
        $cmsPosts->each(function ($cmsPost) use ($uploaderBaseUrl, $defaultUser) {
            if ($cmsPost->attachments()->where('type', AttachmentType::THUMBNAIL->value)->exists()) {
                return;
            }
            $userId = $cmsPost->user?->id ?? $defaultUser->id;
            $cmsPost->attachments()->create([
                'type' => AttachmentType::THUMBNAIL->value,
                'title' => 'thumbnail',
                'url' => Str::replace($uploaderBaseUrl, '', $cmsPost->getRawOriginal('thumbnail')),
                'created_by' => $userId,
                'size' => 0,
                'payload' => json_encode([
                    'is_gallery_item' => false
                ])
            ]);
        });

        $hooks = Hook::query()
            ->whereNotNull('banner')
            ->when($entityId, function ($query, $entityId) use ($entityType) {
                if ($entityType === 'cms_hooks' && $entityId !== null) {
                    return $query->where('id', $entityId);
                }
                return $query;
            })
            ->whereDoesntHave('media', function ($query) {
                $query->where('collection_name', MediaCollectionEnum::BANNER->value);
            })
            ->get();
        $hooks->each(function ($hook) use ($uploaderBaseUrl, $defaultUser) {
            if ($hook->attachments()->where('type', AttachmentType::BANNER->value)->exists()) {
                return;
            }
            $hook->attachments()->create([
                'type' => AttachmentType::BANNER->value,
                'title' => 'banner',
                'url' => Str::replace($uploaderBaseUrl, '', $hook->getRawOriginal('banner')),
                'created_by' => $defaultUser->id,
                'size' => 0,
                'payload' => json_encode([
                    'is_gallery_item' => false
                ])
            ]);
        });

        $communities = Community::query()
            ->whereNotNull('icon_image')
            ->when($entityId, function ($query, $entityId) use ($entityType) {
                if ($entityType === 'support_communities' && $entityId !== null) {
                    return $query->where('id', $entityId);
                }
                return $query;
            })
            ->whereDoesntHave('media', function ($query) {
                $query->where('collection_name', MediaCollectionEnum::ICON->value);
            })
            ->get();
        $communities->each(function ($hook) use ($uploaderBaseUrl, $defaultUser) {
            if ($hook->attachments()->where('type', AttachmentType::ICON->value)->exists()) {
                return;
            }
            $hook->attachments()->create([
                'type' => AttachmentType::ICON->value,
                'title' => 'icon',
                'url' => Str::replace($uploaderBaseUrl, '', $hook->getRawOriginal('icon_image')),
                'created_by' => $defaultUser->id,
                'size' => 0,
                'payload' => json_encode([
                    'is_gallery_item' => false
                ])
            ]);
        });
    }

    private function getFileSizeFromUrl(string $url): ?int
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
        curl_setopt($ch, CURLOPT_MAXREDIRS, 3); // Limit the number of redirects

        $data = curl_exec($ch);
        curl_close($ch);

        if ($data === false) {
            return null;
        }

        if (preg_match('/Content-Length: (\d+)/', $data, $matches)) {
            return (int)$matches[1];
        }

        return null;
    }
}
