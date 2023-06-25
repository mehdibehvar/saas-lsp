<?php

namespace App\Core\BPMS\Shared\Http\Filters;

use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\General\Contracts\EntityFilter;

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
