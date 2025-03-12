<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Exceptions;

use App\Core\BPMS\Entities\Task;
use App\Exceptions\BusinessException;

class DuplicateTaskException extends BusinessException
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
