<?php

namespace App\Core\BPMS\Policies;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;

class TaskPolicy extends Policy
{
    protected string $module = 'crm';
}
