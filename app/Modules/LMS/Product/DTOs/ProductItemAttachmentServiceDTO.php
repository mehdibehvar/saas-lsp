<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Request;

class ProductItemAttachmentServiceDTO
{
    private ProductItem $productItem;
    private ?int $attachmentId;
    private array $file;
    private string $fileType;
    private string $title;

    public static function fromRequest(Request $request, ProductItem $productItem): self
    {
        $self = new self();

        $self->productItem = $productItem;
        $self->attachmentId = $request->get('attachment_id');
        $self->file = json_decode($request->get('file'), true);
        $self->title = $request->get('title');
        $self->fileType = $request->get('type');

        return $self;
    }

    public function getAttachmentId(): ?int
    {
        return $this->attachmentId;
    }

    public function setAttachmentId(int $attachmentId): void
    {
        $this->attachmentId = $attachmentId;
    }

    public function getFile(): array
    {
        return $this->file;
    }

    public function setFile(array $file): void
    {
        $this->file = $file;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getProductItem(): ProductItem
    {
        return $this->productItem;
    }

    public function setProductItem(ProductItem $productItem): void
    {
        $this->productItem = $productItem;
    }

    public function getFileType(): string
    {
        return $this->fileType;
    }

    public function setFileType(string $fileType): void
    {
        $this->fileType = $fileType;
    }
}
