<?php

namespace App\Core\BPMS\Exceptions;

use App\Core\BPMS\Entities\Task;

class DuplicateTaskException extends \RuntimeException
{
    public ?Task $duplicatedTask = null;

    public static function duplicated(Task $duplicatedTask): self
    {
        $exception = new self(
            trans('bpms::error-messages.task_data_duplicated')
        );

        return $exception->setDuplicatedTask($duplicatedTask);
    }

    public function setDuplicatedTask(Task $duplicatedTask): self
    {
        $this->duplicatedTask = $duplicatedTask;

        return $this;
    }
}
