<?php

namespace App\Modules\BPM\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\BPM\Entities\Workflow\Workflow;

class WorkflowsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Workflow::query();
    }

    public function search(?string $keyword): self
    {
        $this->query
            ->orWhere('name_en', 'like', "%$keyword%")
            ->orWhere('name_fa', 'like', "%$keyword%");

        return $this;
    }
}
