<?php

namespace App\Core\BPMS\TaskSearchService;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QueryParams
{
    public function __construct(
        private readonly User    $currentUser,
        private readonly ?string $searchKey = null,
        private readonly ?WorkflowType $type = null,
        private readonly ?bool   $showAny = null,
        private readonly ?string $entityType = null,
        private readonly ?int    $entityId = null,
        private readonly ?string $dateRangeParam = null,
        private readonly ?string $fromDate = null,
        private readonly ?string $toDate = null,
    )
    {
    }

    public function currentUser(): User
    {
        return $this->currentUser;
    }

    public function isDelayed(): bool
    {
        return str_contains($this->dateRangeParam, 'delayed');
    }

    public function existsDataRange(): bool
    {
        return !empty($this->dateRangeParam) || (!empty($this->fromDate) && !empty($this->toDate));
    }

    public function dateRange(): ?DateRange
    {
        if (!empty($this->fromDate) && !empty($this->toDate)) {
            return DateRange::custom($this->fromDate, $this->toDate);
        }

        if (empty($this->dateRangeParam)) {
            return null;
        }

        return DateRange::fromString($this->dateRangeParam);
    }

    public function dateRangeParam(): ?string
    {
        return $this->dateRangeParam;
    }

    public function relatedEntity(): ?object
    {
        if (empty($this->entityType) || empty($this->entityId)) {
            return null;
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
}
