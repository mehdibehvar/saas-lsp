<?php

namespace App\Modules\LMS\Enrollment\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;

class ChapterEnrollmentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = ChapterEnrollment::query();
    }

    public function user(int $id = null): self
    {
        if (is_null($id) or empty($id)) {
            return $this;
        }

        $this->query->where('user_id', $id);

        return $this;
    }

    public function chapter(int $id = null): self
    {
        if (is_null($id) or empty($id)) {
            return $this;
        }

        $this->query->where('chapter_id', $id);

        return $this;
    }

    public function category(int $id = null): self
    {
        if (is_null($id) or empty($id)) {
            return $this;
        }

        $this->query->where('category_id', $id);

        return $this;
    }
}
