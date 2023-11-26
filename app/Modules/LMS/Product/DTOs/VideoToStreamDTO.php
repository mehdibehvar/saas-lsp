<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\Entities\Product;

class VideoToStreamDTO
{
    public function __construct(
        private Product     $product,
        private VideoStream $videoStream,
        private int         $attachmentId,
        private string      $attachmentTitle,
        private string      $attachmentFullUrl,
    )
    {
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): self
    {
        $this->product = $product;

        return $this;
    }

    public function getVideoStream(): VideoStream
    {
        return $this->videoStream;
    }

    public function setVideoStream(VideoStream $videoStream): self
    {
        $this->videoStream = $videoStream;

        return $this;
    }

    public function getAttachmentId(): int
    {
        return $this->attachmentId;
    }

    public function setAttachmentId(int $attachmentId): self
    {
        $this->attachmentId = $attachmentId;

        return $this;
    }

    public function getAttachmentTitle(): string
    {
        return $this->attachmentTitle;
    }

    public function setAttachmentTitle(string $attachmentTitle): self
    {
        $this->attachmentTitle = $attachmentTitle;

        return $this;
    }

    public function getAttachmentFullUrl(): string
    {
        return $this->attachmentFullUrl;
    }

    public function setAttachmentFullUrl(string $attachmentFullUrl): self
    {
        $this->attachmentFullUrl = $attachmentFullUrl;

        return $this;
    }
}
