<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\DTOs\ProductItemAttachmentServiceDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ProductItemAttachmentService
{
    private ?VideoStream $videoStream;

    private ?string $streamSetting;

    public function __construct(
        private ProductItemAttachmentServiceDTO $serviceDTO
    ) {
        $this->streamSetting = (
            !config('services.video_streaming.api_key')
            || !config('services.video_streaming.provider')
        ) ? null : config('services.video_streaming.provider');

        $this->videoStream = $this->initVideoStream();
    }

    public function save(): Attachment
    {
        if ($this->serviceDTO->getAttachmentId()) {
            return $this->updateAttachment();
        }

        return $this->createAttachment();
    }

    private function updateAttachment(): Attachment
    {
        $attachment       = Attachment::find($this->serviceDTO->getAttachmentId());
        $fileData         = $this->serviceDTO->getFile();
        $fileData['type'] = $this->serviceDTO->getFileType();

        return Attachment::createOrUpdate($fileData, $this->serviceDTO->getTitle(), $attachment);
    }

    private function createAttachment(): Attachment
    {
        $fileData         = $this->serviceDTO->getFile();
        $fileData['type'] = $this->serviceDTO->getFileType();

        $attachment = Attachment::createOrUpdate($fileData, $this->serviceDTO->getTitle());

        $this->addAttachmentToProductItem($attachment);
        $this->uploadToStreamService($attachment);

        return $attachment;
    }

    private function uploadToStreamService(Attachment $attachment): bool
    {
        $product = $this->serviceDTO->getProductItem()->product;

        if ((!$product->use_streaming && !$product->stream_id) || AttachmentType::MAIN_VIDEO !== $attachment->type) {
            return false;
        }

        $response = $this->videoStream?->createVideo($product->stream_id, $attachment->title, Storage::url($attachment->url));
        if(!$response->isSuccessful()){
            throw ProductItemApplicationException::streamingFileAttachmentNotCreated();
        }
        $attachment->stream_id      = $response->getVideoId();
        $attachment->stream_service = $this->serviceDTO->getProductItem()->product->stream_service;
        $attachment->save();

        return true;
    }

    private function addAttachmentToProductItem(Attachment $attachment): void
    {
        $productItem = $this->serviceDTO->getProductItem();
        if ($productItem->hasMainVideo() && $attachment->isMainVideo()) {
            throw ProductItemApplicationException::duplicateVideo();
        }

        $productItem->attachments()->save($attachment);

        if ($attachment->isMainVideo()) {
            $this->updateProductItemAttachmentDurationSum($productItem);
            $this->updateChapterAttachmentDurationSum($productItem->parent);
            $this->updateProductAttachmentDurationSum($productItem->product);
        }
    }

    private function updateProductItemAttachmentDurationSum(ProductItem $productItem): bool
    {
        $payload                            = json_decode($this->productItem->payload ?? '', true) ?? [];
        $payload['attachment_duration_sum'] = $productItem->attachments()->sum('duration');

        return $productItem->update([
            'payload' => json_encode($payload),
        ]);
    }

    private function updateChapterAttachmentDurationSum(ProductItem $chapter): bool
    {
        $parentPayload = json_decode($chapter->payload ?? '', true) ?? [];

        $parentChildrenIds = ProductItem::where('parent_id', $chapter->id)->pluck('id')->toArray() ?? [];
        $attachmentsIds    = HasAttachment::where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $parentChildrenIds)
            ->pluck('attachment_id')
            ->toArray()
        ;

        $parentPayload['attachment_duration_sum'] = Attachment::query()
            ->whereIn('id', $attachmentsIds)
            ->sum('duration') ?? 0
        ;

        return $chapter->update([
            'payload' => json_encode($parentPayload),
        ]);
    }

    private function updateProductAttachmentDurationSum(Product $product): bool
    {
        $meta = $product->meta ?? [];

        $attachmentsIds = HasAttachment::query()
            ->where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $product->items()->pluck('id')->toArray())
            ->pluck('attachment_id')
            ->toArray()
        ;

        $meta['attachment_duration_sum'] = Attachment::query()
            ->whereIn('id', $attachmentsIds)
            ->sum('duration')
        ;

        return $product->update([
            'meta' => $meta,
        ]);
    }

    private function initVideoStream(): ?VideoStream
    {
        try {
            return $this->streamSetting ? new VideoStream() : null;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }

        return null;
    }
}
