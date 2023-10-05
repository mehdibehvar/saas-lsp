<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\User\Entities\User;

class TaskUpdated
{
    public function __construct(public Task $updatedTask, public TaskDTO $data, public User $updatedBy)
    {
    }
}
