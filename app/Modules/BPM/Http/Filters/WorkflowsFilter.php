<?php

namespace Modules\BPM\Http\Filters;

use Core\Contracts\EntityFilter;
use Modules\BPM\Entities\Workflow\Workflow;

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
