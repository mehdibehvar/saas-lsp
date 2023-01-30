<?php

namespace Modules\LMS\DTOs;

use Carbon\Carbon;
use Illuminate\Http\Request;

class UpdateProductDTO
{
    private int $productType;
    private ?int $accessType;
    private string $title;
    private string $slug;
    private Carbon $startsAt;
    private Carbon $saleStartsAt;
    private int $categoryId;
    private array $preReqs;
    private array $tags;
    private array $giftProducts;
    private int $estimatedTime;
    private ?int $demoItems;
    private int $teacher1Id;
    private int $teacher1Share;
    private ?int $teacher2Id;
    private ?int $teacher2Share;
    private ?int $teacher3Id;
    private ?int $teacher3Share;
    private int $price;
    private ?int $status;
    private string $bannerFile;
    private string $catalogueFile;
    private ?int $prepayment;
    private ?int $installmentCount;
    private int $isOnSale;
    private array $interviewerIds;
    private int $requiresCrm;
    private bool $isProtected;

    public static function fromRequest(array $data): self
    {
        $updateProduct = new self();
        $updateProduct->productType = $data['type'] ?? '';
        $updateProduct->title = $data['title'] ?? '';
        $updateProduct->slug = $data['slug'] ?? '';
        $updateProduct->startsAt = Carbon::parse($data['starts_at']);
        $updateProduct->saleStartsAt = Carbon::parse($data['sale_starts_at']);
        $updateProduct->accessType = $data['access_type'] ?? '';
        $updateProduct->categoryId = isset($data['category_id']) ? intval($data['category_id'][0]) : 0;
        $updateProduct->preReqs = $data['pre_reqs'] ?? [];
        $updateProduct->tags = $data['tags'] ?? [];
        $updateProduct->interviewerIds = $data['interviewer_ids'] ?? [];
        $updateProduct->giftProducts = $data['gift_products'] ?? [];
        $updateProduct->estimatedTime = $data['estimated_time'] ?? 0;
        $updateProduct->teacher1Id = $data['teacher1_id'];
        $updateProduct->teacher1Share = $data['teacher1_share'];
        $updateProduct->teacher2Id = $data['teacher2_id'] ?? null;
        $updateProduct->teacher2Share = $data['teacher2_share'] ?? null;
        $updateProduct->teacher3Id = $data['teacher3_id'] ?? null;
        $updateProduct->teacher3Share = $data['teacher3_share'] ?? null;
        $updateProduct->demoItems = $data['demo_items'] ?? 0;
        $updateProduct->bannerFile = $data['banner_file'] ?? '';
        $updateProduct->catalogueFile = $data['catalogue_file'] ?? '';
        $updateProduct->price = $data['price'] ?? 0;
        $updateProduct->status = $data['status'] ?? null;
        $updateProduct->prepayment = $data['prepayment'] ?? null;
        $updateProduct->installmentCount = $data['installment_count'] ?? null;
        $updateProduct->isOnSale = isset($data['is_on_sale']) ? 1 : 0;
        $updateProduct->requiresCrm = isset($data['requires_crm']) ? 1 : 0;
        $updateProduct->isProtected = isset($data['is_protected']) ? 1 : 0;

        return $updateProduct;
    }

    public function getProductType(): int
    {
        return $this->productType;
    }

    public function getAccessType(): int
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

    public function getStartsAt(): Carbon
    {
        return $this->startsAt;
    }

    public function getSaleStartsAt(): Carbon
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

    public function getDemoItems(): ?int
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

    public function getStatus(): int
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

    public function getPrepayment(): ?int
    {
        return $this->prepayment;
    }

    public function getInstallmentCount(): ?int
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
