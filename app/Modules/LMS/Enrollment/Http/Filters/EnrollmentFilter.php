<?php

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
        if (is_null($minProgress)) {
            return $this;
        }

        //TODO: add affiliate_agent, utm_log tables ->whereRaw('(completed_count/(main_items_count+1)) >= ?', [$minProgress])
        $this->query = Enrollment::with(['user', 'entity']);

        return $this;
    }

    public function search(?string $keyword = null): self
    {
        if (empty($keyword) or is_null($keyword)) {
            return $this;
        }

        $this->query->whereIn('user_id',
            User::query()
                ->select('id')
                ->where('display_name', 'LIKE', "%{$keyword}%")
                ->orWhere('id', "$keyword")
                ->orWhere('email', 'LIKE', "%{$keyword}%")
                ->orWhere('real_name', 'LIKE', "%{$keyword}%")
                ->get()
        );

        return $this;
    }

    public function product(?string $id = null): self
    {
        if (empty($id) or is_null($id)) {
            return $this;
        }

        $this->query
            ->where('entity_type', 'lms_products')
            ->where('entity_id', $id);

        return $this;
    }

    public function type(?string $type = null): self
    {
        if (empty($type) or is_null($type)) {
            return $this;
        }

        $this->query->where('type', EnrollmentType::from($type));

        return $this;
    }
}
