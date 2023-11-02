<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\DTOs\ProductItemAttachmentServiceDTO;
use Mockery\Exception;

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
        $this->productItemAttachmentServiceDTO->getProductItem()->addAttachment($attachment);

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
}
