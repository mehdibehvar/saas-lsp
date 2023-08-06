<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class UpdateProductDTO
{
    private ?int $productId;
    private int $productType;
    private string $title;
    private string $slug;
    private string $ageRange;
    private string $supportType;
    private ?int $supertype;
    private Carbon $startsAt;
    private int $categoryId;
    private array $preReqs;
    private array $tags;
    private array $giftProducts;
    private int $estimatedTime;
    private ?array $teachers = [];
    private int $price;
    private ?int $status;
    private ?int $prepayment;
    private ?int $installmentCount;
    private int $isOnSale;
    private array $interviewerIds;
    private bool $isProtected;
    private ?array $freeAccess;
    private ?int $streamService;
    private ?string $streamId;
    private bool $isDownloadable;
    private bool $requiredInterview;
    private int $saleDays;
    private int $cycleDays;
    private array $persoanIds;
    private ?int $communityId;

    public static function fromRequest(array $data): self
    {
        $updateProduct = new self();
        $updateProduct->productId = $data['product_id'] ?? null;
        $updateProduct->productType = $data['type'] ?? '';
        $updateProduct->title = $data['title'] ?? '';
        $updateProduct->slug = $data['slug'] ?? '';
        $updateProduct->ageRange = $data['age_range'];
        $updateProduct->supportType = $data['support_type'];
        $updateProduct->supertype = $data['supertype'] ?? null;
        $updateProduct->startsAt = Carbon::parse($data['starts_at']);
        $updateProduct->categoryId = isset($data['categories']) ? intval($data['categories']) : null;
        $updateProduct->preReqs = $data['pre_reqs'] ?? [];
        $updateProduct->tags = $data['tags'] ?? null;
        $updateProduct->interviewerIds = $data['interviewer_ids'] ?? [];
        $updateProduct->giftProducts = $data['gift_products'] ?? [];
        $updateProduct->estimatedTime = $data['estimated_time'] ?? 0;
        $updateProduct->price = $data['price'] ?? 0;
        $updateProduct->status = $data['status'] ?? null;
        $updateProduct->prepayment = $data['prepayment'] ?? null;
        $updateProduct->installmentCount = $data['installment_count'] ?? null;
        $updateProduct->isOnSale = isset($data['is_on_sale']) ? 1 : 0;
        $updateProduct->isProtected = isset($data['is_protected']) ? 1 : 0;
        $updateProduct->freeAccess = $data['free_access'] ?? [];
        $updateProduct->streamService = $data['stream_service'] ?? null;
        $updateProduct->streamId = $data['stream_id'] ?? null;
        $updateProduct->isDownloadable = $data['is_downloadable'] ?? 0;
        $updateProduct->requiredInterview = $data['required_interview'] ?? 0;
        $updateProduct->saleDays = $data['sale_days'] ?? null;
        $updateProduct->cycleDays = $data['cycle_days'][0] ?? null;
        $updateProduct->persoanIds = $data['persona_ids'] ?? [];
        $updateProduct->communityId = $data['community_id'] ?? null;

        !isset($data['teacher_id']) ?: $updateProduct->teachers[] = ['id' => $data['teacher_id'], 'share' => $data['teacher_share']];
        !isset($data['teacher2_id']) ?: $updateProduct->teachers[] = ['id' => $data['teacher2_id'], 'share' => $data['teacher2_share']];
        !isset($data['teacher3_id']) ?: $updateProduct->teachers[] = ['id' => $data['teacher3_id'], 'share' => $data['teacher3_share']];

        return $updateProduct;
    }

    public function getAgeRange(): string
    {
        return $this->ageRange;
    }

    public function getSupportType(): string
    {
        return $this->supportType;
    }

    public function getSupertype(): ?string
    {
        return $this->supertype;
    }

    public function getProductId(): ?int
    {
        return $this->productId;
    }

    public function getProductType(): int
    {
        return $this->productType;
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
        $items = [];
        foreach ($this->giftProducts as $item) {
            [$id, $type] = explode('-', $item);
            if ($type == 'product') {
                $items['products'][] = $id;
            } elseif ($type == 'product_item') {
                $items['product_item'][] = $id;
            }
        }

        return $items;
    }

    public function getEstimatedTime(): int
    {
        return $this->estimatedTime;
    }

    public function getTeachers(): array
    {
        return $this->teachers;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getStatus(): int
    {
        return $this->status;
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

    public function isProtected(): bool
    {
        return $this->isProtected;
    }

    public function getFreeAccess(): array|null
    {
        return $this->freeAccess;
    }

    public function getStreamService(): ?int
    {
        return $this->streamService;
    }

    public function getStreamId(): ?string
    {
        return $this->streamId;
    }

    public function getIsDownloadable(): bool
    {
        return $this->isDownloadable;
    }

    public function getIsRequiredInterview(): bool
    {
        return $this->requiredInterview;
    }

    public function getSaleDays(): int
    {
        return $this->saleDays;
    }

    public function getCycleDays(): int
    {
        return $this->cycleDays;
    }

    public function getPersonaIds(): array
    {
        return $this->persoanIds;
    }

    public function getCommunityId(): ?int
    {
        return $this->communityId;
    }
}
