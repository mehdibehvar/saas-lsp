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

namespace App\Modules\LMS\Enrollment\Entities;

use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int id
 * @property int product_item_id
 * @property int enrollment_id
 * @property int user_id
 * @property int visit_count
 * @property null|Carbon first_visited_at
 * @property null|Carbon first_played_at
 * @property null|Carbon last_visited_at
 * @property null|Carbon last_played_at
 * @property null|Carbon completed_at
 * @property string ip
 * @property null|Carbon updated_at
 * @property null|Carbon created_at
 */
class EnrollmentLog extends BaseModel
{
    public $table = 'lms_enrollment_logs';

    protected $guarded = [
        'id'
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public static function visited(ProductItem $productItem, Enrollment $enrollment, User $user, string $ip): self
    {
        $enrollmentLogDto = new EnrollmentLogDTO(
            $productItem->product,
            $productItem,
            $user,
            $ip,
            EnrollmentLogType::Visited
        );

        return (new EnrollmentLogService())->log($enrollmentLogDto);
    }

    public static function completed(ProductItem $productItem, Enrollment $enrollment, User $user, string $ip): self
    {
        $enrollmentLogDto = new EnrollmentLogDTO(
            $productItem->product,
            $productItem,
            $user,
            $ip,
            EnrollmentLogType::Completed
        );

        return (new EnrollmentLogService())->log($enrollmentLogDto);
    }

    public static function played(ProductItem $productItem, Enrollment $enrollment, User $user, string $ip): self
    {
        $enrollmentLogDto = new EnrollmentLogDTO(
            $productItem->product,
            $productItem,
            $user,
            $ip,
            EnrollmentLogType::Played
        );

        return (new EnrollmentLogService())->log($enrollmentLogDto);
    }

    public function addVisit(): self
    {
        $this->visit_count = +1;

        return $this;
    }

    public function updateFirstVisitedAt(Carbon $carbon): self
    {
        $this->first_visited_at = $carbon;

        return $this;
    }

    public function updateLastVisitedAt(Carbon $carbon): self
    {
        $this->last_visited_at = $carbon;

        return $this;
    }

    public function updateFirstPlayedAt(Carbon $carbon): self
    {
        $this->first_played_at = $carbon;

        return $this;
    }

    public function updateLastPlayedAt(Carbon $carbon): self
    {
        $this->last_played_at = $carbon;

        return $this;
    }

    public function updateCompletedAt(Carbon $carbon): self
    {
        $this->completed_at = $carbon;

        return $this;
    }

    public function setNewIp(string $ip): self
    {
        $this->ip = $ip;

        return $this;
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'product_item_id');
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
