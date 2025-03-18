<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Services\TaskSearch;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use App\Exceptions\LSPInvalidData;
use Illuminate\Support\Facades\DB;

class CRMSearchParams
{
    public ?string $searchKey = null;

    public ?WorkflowType $type = null;

    public ?bool $showAny = null;

    public ?string $entityType = null;

    public ?int $entityId = null;

    public ?string $dateRange = null;

    public ?string $fromDate = null;

    public ?string $toDate = null;

    public ?int $failureReason = null;

    public ?int $owner = null;

    public ?TaskDateRange $scope = null;

    public SearchType $searchType = SearchType::LOCALLY;
    public ?SuccessProbability $successProbability = null;
    public ?TaskPriority $priority = null;
    public ?int $userRequestCount = null;

    public function __construct(
        public readonly User $currentUser
    ) {
    }

    public function existsDataRange(): bool
    {
        return !empty($this->fromDate) && !empty($this->toDate);
    }

    public function dateRange(): ?DateRange
    {
        if (empty($this->fromDate) || empty($this->toDate)) {
            return null;
        }

        return DateRange::custom($this->fromDate, $this->toDate);
    }

    public function relatedEntity(): ?object
    {
        if (empty($this->entityType) || empty($this->entityId)) {
            return null;
        }

        if (!\in_array($this->entityType, ['lms_products', 'shop_products', 'hlms_courses', 'survey_items'], true)) {
            throw new LSPInvalidData('فیلتر اعمال شده معتبر نمی باشد.');
        }

        $relatedEntity = DB::table($this->entityType)->find($this->entityId);
        if (null !== $relatedEntity) {
            $relatedEntity->tableName = $this->entityType;
        }

        return $relatedEntity;
    }

    public function hasBeenSearched(): bool
    {
        return !empty($this->searchKey);
    }
}
