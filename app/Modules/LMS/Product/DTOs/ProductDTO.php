<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use Carbon\Carbon;

class ProductDTO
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
    private int $durationHours;
    private ?array $teachers = [];
    private int $price;
    private ?int $status;
    private ?int $prepayment;
    private ?int $installmentCount;
    private int $isOnSale;
    private int $dontList;
    private ?string $customLanding;
    private int $landingType;
    private ?string $externalScreenUrl;
    private array $interviewerIds;
    private bool $isProtected;
    private ?array $freeAccess;
    private ?int $streamService;
    private ?string $streamId;
    private bool $useStreaming;
    private bool $requiredInterview;
    private bool $requiredAdviser;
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
        $updateProduct->tags = $data['tags'] ?? [];
        $updateProduct->interviewerIds = $data['interviewer_ids'] ?? [];
        $updateProduct->giftProducts = $data['gift_products'] ?? [];
        $updateProduct->estimatedTime = $data['estimated_time'] ?? 0;
        $updateProduct->durationHours = $data['duration_hours'] ?? 0;
        $updateProduct->price = $data['price'] ?? 0;
        $updateProduct->status = $data['status'] ?? null;
        $updateProduct->prepayment = $data['prepayment'] ?? null;
        $updateProduct->installmentCount = $data['installment_count'] ?? null;
        $updateProduct->isOnSale = isset($data['is_on_sale']);
        $updateProduct->dontList = isset($data['dont_list']);
        $updateProduct->customLanding = $data['custom_landing'];
        $updateProduct->landingType = $data['landing_type'];
        $updateProduct->externalScreenUrl = $data['external_screen_url'];
        $updateProduct->isProtected = isset($data['is_protected']);
        $updateProduct->freeAccess = $data['free_access'] ?? [];
        $updateProduct->streamService = $data['stream_service'] ?? null;
        $updateProduct->streamId = $data['stream_id'] ?? null;
        $updateProduct->useStreaming = ($data['use_streaming'] ?? null) == "true";
        $updateProduct->requiredInterview = $data['required_interview'] ?? 0;
        $updateProduct->requiredAdviser = $data['required_adviser'] ?? 0;
        $updateProduct->saleDays = $data['sale_days'] ?? null;
        $updateProduct->cycleDays = $data['cycle_days'][0] ?? null;
        $updateProduct->persoanIds = $data['persona_ids'] ?? [];
        $updateProduct->communityId = $data['community_id'] ?? null;

        foreach ($data['faculty_id'] ?? [] as $key => $facultyId) {
            if (! $facultyId) {
                continue;
            }
            $updateProduct->teachers[$facultyId] = [
                'type' => $data['faculty_type'][$key],
                'level' => $data['faculty_level'][$key],
                'share' => $data['faculty_share'][$key],
                'is_main' => $data['faculty_is_main'][$key],
            ];
        }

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
        foreach ($this->giftProducts as $id) {
            $items['products'][] = $id;
        }

        return $items;
    }

    public function getEstimatedTime(): int
    {
        return $this->estimatedTime;
    }

    public function getDurationHours(): int
    {
        return $this->durationHours;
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

    public function getDontList(): int
    {
        return $this->dontList;
    }

    public function getCustomLanding(): ?string
    {
        return $this->customLanding;
    }

    public function getLandingType(): int
    {
        return $this->landingType;
    }

    public function getExternalScreenUrl(): ?string
    {
        return $this->externalScreenUrl;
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

    public function getUseStreaming(): bool
    {
        return $this->useStreaming;
    }

    public function getIsRequiredInterview(): bool
    {
        return $this->requiredInterview;
    }

    public function getIsRequiredAdviser(): bool
    {
        return $this->requiredAdviser;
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
