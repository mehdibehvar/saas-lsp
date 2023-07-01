<?php

namespace App\Modules\LMS\Enrollment\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;

class EnrollmentLogFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = EnrollmentLog::query();
    }

    public function user(int $id): self
    {
        $this->query->where('user_id', $id);

        return $this;
    }

    public function enrollment(?int $id = null): self
    {
        if (is_null($id)) {
            return $this;
        }

        $this->query->where('enrollment_id', $id);

        return $this;
    }

    public function productItem(?int $id = null): self
    {
        if (is_null($id)) {
            return $this;
        }

        $this->query->where('product_item_id', $id);

        return $this;
    }
}
