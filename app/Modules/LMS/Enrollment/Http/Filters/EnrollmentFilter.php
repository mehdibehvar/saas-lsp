<?php

declare(strict_types=1);

namespace App\Modules\LMS\Enrollment\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;

class EnrollmentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Enrollment::query();
    }

    public function initEnrollmentQuery(?int $minProgress = null): self
    {
        if ($minProgress === null) {
            return $this;
        }

        //TODO: add affiliate_agent, utm_log tables ->whereRaw('(completed_count/(main_items_count+1)) >= ?', [$minProgress])
        $this->query = Enrollment::with(['user', 'entity']);

        return $this;
    }

    public function search(?string $keyword = null): self
    {
        if (empty($keyword) or $keyword === null) {
            return $this;
        }

        $this->query->whereIn(
            'user_id',
            User::query()
                ->select('id')
                ->where('display_name', 'LIKE', "%{$keyword}%")
                ->orWhere('id', "{$keyword}")
                ->orWhere('email', 'LIKE', "%{$keyword}%")
                ->orWhere('real_name', 'LIKE', "%{$keyword}%")
                ->get()
        );

        return $this;
    }

    public function product(?string $id = null): self
    {
        if (empty($id) or $id === null) {
            return $this;
        }

        $this->query
            ->where('entity_type', 'lms_products')
            ->where('entity_id', $id);

        return $this;
    }

    public function type(?string $type = null): self
    {
        if (empty($type) or $type === null) {
            return $this;
        }

        $this->query->where('type', EnrollmentType::from($type));

        return $this;
    }

    public function progressPercent(int $percent = 0, string $operator = '>='): self
    {
        $this->query->when($percent, function ($query) use ($percent, $operator) {
            $query->where('progress_percent', $operator, $percent);
        });

        return $this;
    }
}
