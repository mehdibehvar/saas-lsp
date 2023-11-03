<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\DTOs\ProductItemAttachmentServiceDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Exception;

class ProductItemAttachmentService
{
    private ?VideoStream $videoStream;
    public function __construct(private ProductItemAttachmentServiceDTO $productItemAttachmentServiceDTO)
    {
        try {
            $this->videoStream = new VideoStream();
        } catch (Exception $exception) {
            $this->videoStream = null;
        }
    }

    public function save(): Attachment
    {
        if ($this->productItemAttachmentServiceDTO->getAttachmentId()) {
            return $this->updateAttachment();
        } else {
            return $this->createAttachment();
        }
    }

    private function updateAttachment(): Attachment
    {
        $attachment = Attachment::find($this->productItemAttachmentServiceDTO->getAttachmentId());
        $fileData = $this->productItemAttachmentServiceDTO->getFile();
        if ($fileData['extension'] == 'mp4') {
            $fileData['type'] = 'main_video';
        }

        return Attachment::createOrUpdate($fileData, $this->productItemAttachmentServiceDTO->getTitle(), $attachment);
    }

    private function createAttachment(): Attachment
    {
        $fileData = $this->productItemAttachmentServiceDTO->getFile();
        if ($fileData['extension'] == 'mp4') {
            $fileData['type'] = 'main_video';
        }
        $attachment = Attachment::createOrUpdate($fileData, $this->productItemAttachmentServiceDTO->getTitle());

        $this->addAttachmentToProductItem($attachment);
        $this->uploadToStreamService($attachment);

        return $attachment;
    }

    private function uploadToStreamService(Attachment $attachment)
    {
        $product = $this->productItemAttachmentServiceDTO->getProductItem()->product;

        if (!$product->use_streaming && !$product->stream_id && $attachment->type != AttachmentType::MAIN_VIDEO) {
            return;
        }

        $this->videoStream?->updateVideo($attachment->id, $attachment->title);
    }

    private function addAttachmentToProductItem(Attachment $attachment): void
    {
        $productItem = $this->productItemAttachmentServiceDTO->getProductItem();
        if ($productItem->hasMainVideo() && $attachment->isMainVideo()) {
            throw ProductItemApplicationException::duplicateVideo();
        }

        $productItem->attachments()->save($attachment);

        $this->updateProductItemAttachmentDurationSum($productItem);
        $this->updateChapterAttachmentDurationSum($productItem->parent);
        $this->updateProductAttachmentDurationSum($productItem->product);
    }

    private function updateProductItemAttachmentDurationSum(ProductItem $productItem): void
    {
        $payload = json_decode($this->productItem->payload ?? '', true) ?? [];
        $payload['attachment_duration_sum'] = $productItem->attachments()->sum('duration');

        $productItem->update([
            'payload' => json_encode($payload),
        ]);
    }

    private function updateChapterAttachmentDurationSum(ProductItem $chapter): void
    {
        $parentPayload = json_decode($chapter->payload ?? '', true) ?? [];

        $parentChildrenIds = ProductItem::where('parent_id', $chapter->id)->pluck('id')->toArray() ?? [];
        $attachmentsIds = HasAttachment::where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $parentChildrenIds)
            ->pluck('attachment_id')
            ->toArray();

        $parentPayload['attachment_duration_sum'] = Attachment::query()
            ->whereIn('id', $attachmentsIds)
            ->sum('duration') ?? 0;

        $chapter->update([
            'payload' => json_encode($parentPayload),
        ]);
    }

    private function updateProductAttachmentDurationSum(Product $product): void
    {
        $meta = $product->meta ?? [];

        $attachmentsIds = HasAttachment::query()
            ->where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $product->items()->pluck('id')->toArray())
            ->pluck('attachment_id')
            ->toArray();

        $meta['attachment_duration_sum'] = Attachment::query()
            ->whereIn('id', $attachmentsIds)
            ->sum('duration');

        $product->update([
            'meta' => $meta,
        ]);
    }
}

