<?php

namespace Modules\LMS\DTOs;

use Illuminate\Http\Request;

class UpdateProductDTO
{
    private string $productType;
    private string $accessType;
    private string $title;
    private string $slug;
    private string $startsAt;
    private string $saleStartsAt;
    private int $categoryId;
    private array $preReqs;
    private array $tags;
    private array $giftProducts;
    private int $estimatedTime;
    private int $demoItems;
    private int $teacher1Id;
    private int $teacher1Share;
    private int $teacher2Id;
    private int $teacher2Share;
    private int $teacher3Id;
    private int $teacher3Share;
    private int $price;
    private string $status;
    private string $bannerFile;
    private string $catalogueFile;
    private int $prepayment;
    private int $installmentCount;
    private int $isOnSale;
    private array $interviewerIds;
    private int $requiresCrm;
    private bool $isProtected;

    public static function fromRequest(array $data): self
    {
        $updateProduct = new self();
        $updateProduct->productType = strval($data['type']);
        $updateProduct->title = strval($data['title']);
        $updateProduct->slug = strval($data['slug']);
        $updateProduct->startsAt = strval($data['starts_at']);
        $updateProduct->saleStartsAt = strval($data['sale_starts_at']);
        $updateProduct->accessType = strval($data['access_type']);
        $updateProduct->categoryId = isset($data['category_id']) ? intval($data['category_id'][0]) : 0;
        $updateProduct->preReqs = (array)$data['pre_reqs'];
        $updateProduct->tags = (array)$data['tags'];
        $updateProduct->interviewerIds = (array)$data['interviewer_ids'];
        $updateProduct->giftProducts = (array)$data['gift_products'];
        $updateProduct->estimatedTime = intval($data['estimated_time']);
        $updateProduct->teacher1Id = isset($data['teacher_id']) ? intval($data['teacher_id'][0]) : null;
        $updateProduct->teacher1Share = intval($data['teacher_share']);
        $updateProduct->teacher2Id = isset($data['teacher2_id']) ? intval($data['teacher2_id'][0]) : null;
        $updateProduct->teacher2Share = intval($data['teacher2_share']);
        $updateProduct->teacher3Id = isset($data['teacher3_id']) ? intval($data['teacher3_id'][0]) : null;
        $updateProduct->teacher3Share = intval($data['teacher3_share']);
        $updateProduct->demoItems = intval($data['demo_items']);
        $updateProduct->bannerFile = $data['banner_file'];
        $updateProduct->catalogueFile = $data['catalogue_file'];
        $updateProduct->price = intval($data['price']);
        $updateProduct->status = strval($data['status']);
        $updateProduct->prepayment = intval($data['prepayment']);
        $updateProduct->installmentCount = intval($data['installment_count']);
        $updateProduct->isOnSale = isset($data['is_on_sale']) ? 1 : 0;
        $updateProduct->requiresCrm = isset($data['requires_crm']) ? 1 : 0;
        $updateProduct->isProtected = isset($data['is_protected']) ? 1 : 0;

        return $updateProduct;
    }

    public function getProductType(): string
    {
        return $this->productType;
    }

    public function getAccessType(): string
    {
        return $this->accessType;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getStartsAt(): string
    {
        return $this->startsAt;
    }

    public function getSaleStartsAt(): string
    {
        return $this->saleStartsAt;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getPreReqs(): array
    {
        return $this->preReqs;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getGiftProducts(): array
    {
        return $this->giftProducts;
    }

    public function getEstimatedTime(): int
    {
        return $this->estimatedTime;
    }

    public function getDemoItems(): int
    {
        return $this->demoItems;
    }

    public function getTeacher1Id(): int
    {
        return $this->teacher1Id;
    }

    public function getTeacher1Share(): int
    {
        return $this->teacher1Share;
    }

    public function getTeacher2Id(): int
    {
        return $this->teacher2Id;
    }

    public function getTeacher2Share(): int
    {
        return $this->teacher2Share;
    }

    public function getTeacher3Id(): int
    {
        return $this->teacher3Id;
    }

    public function getTeacher3Share(): int
    {
        return $this->teacher3Share;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getBannerFile(): string
    {
        return $this->bannerFile;
    }

    public function getCatalogueFile(): string
    {
        return $this->catalogueFile;
    }

    public function getPrepayment(): int
    {
        return $this->prepayment;
    }

    public function getInstallmentCount(): int
    {
        return $this->installmentCount;
    }

    public function getIsOnSale(): int
    {
        return $this->isOnSale;
    }

    public function getInterviewerIds(): array
    {
        return $this->interviewerIds;
    }

    public function getRequiresCrm(): int
    {
        return $this->requiresCrm;
    }

    public function isProtected(): bool
    {
        return $this->isProtected;
    }
}
