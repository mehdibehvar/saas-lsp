<?php

namespace App\Core\BPMS\TaskSearchService;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CRMSearchParams
{
    private ?string $searchKey = null;
    private ?WorkflowType $type = null;
    private ?bool $showAny = null;
    private ?string $entityType = null;
    private ?int $entityId = null;
    private ?string $dateRange = null;
    private ?string $fromDate = null;
    private ?string $toDate = null;
    private ?int $failureReason = null;
    private ?int $owner = null;

    public function __construct(private readonly User $currentUser)
    {
    }

    public function currentUser(): User
    {
        return $this->currentUser;
    }

    public function isDelayed(): bool
    {
        return str_contains($this->dateRange, 'delayed');
    }

    public function existsDataRange(): bool
    {
        return !empty($this->dateRange) || (!empty($this->fromDate) && !empty($this->toDate));
    }

    public function dateRange(): ?DateRange
    {
        if (!empty($this->fromDate) && !empty($this->toDate)) {
            return DateRange::custom($this->fromDate, $this->toDate);
        }

        if (empty($this->dateRange)) {
            return null;
        }

        return DateRange::fromString($this->dateRange);
    }

    public function dateRangeParam(): ?string
    {
        return $this->dateRange;
    }

    public function relatedEntity(): ?object
    {
        if (empty($this->entityType) || empty($this->entityId)) {
            return null;
        }

        if (!in_array($this->entityType, ['lms_products', 'shop_products', 'hlms_courses', 'survey_items'])) {
            throw new InvalidArgumentException('فیلتر اعمال شده معتبر نمی باشد.');
        }

        $relatedEntity = DB::table($this->entityType)->find($this->entityId);
        if (!is_null($relatedEntity)) {
            $relatedEntity->tableName = $this->entityType;
        }

        return $relatedEntity;
    }

    public function hasBeenSearched(): bool
    {
        return !empty($this->searchKey);
    }

    public function searchKey(): ?string
    {
        return $this->searchKey;
    }

    public function showAny(): bool
    {
        return (bool)$this->showAny;
    }

    public function type(): ?WorkflowType
    {
        return $this->type;
    }

    public function failureReason(): ?int
    {
        return $this->failureReason;
    }

    public function owner(): ?int
    {
        return $this->owner;
    }

    // Setters
    public function setSearchKey(?string $searchKey): self
    {
        $this->searchKey = $searchKey;

        return $this;
    }

    public function setType(?WorkflowType $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function setShowAny(?bool $showAny): self
    {
        $this->showAny = $showAny;

        return $this;
    }

    public function setEntityType(?string $entityType): self
    {
        $this->entityType = $entityType;

        return $this;
    }

    public function setEntityId(?int $entityId): self
    {
        $this->entityId = $entityId;

        return $this;
    }

    public function setDateRange(?string $dateRange): self
    {
        $this->dateRange = $dateRange;

        return $this;
    }

    public function setFromDate(?string $fromDate): self
    {
        $this->fromDate = $fromDate;

        return $this;
    }

    public function setToDate(?string $toDate): self
    {
        $this->toDate = $toDate;

        return $this;
    }

    public function setFailureReason(?int $failureReason): self
    {
        $this->failureReason = $failureReason;

        return $this;
    }

    public function setOwner(?int $owner): self
    {
        $this->owner = $owner;

        return $this;
    }
}
