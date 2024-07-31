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

namespace App\Core\Notify\Services\Notification\Commands\SmsCode;

use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\Notify\Repositories\SmsCodeRepository;
use App\Core\User\Repositories\UserRepository;

class SmsCodeRepositoryService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly SmsCodeRepository $smsCodeRepository,
        private readonly WorkflowRepository $workflowRepository,
        private readonly TaskRepository $taskRepository
    ) {
    }

    public function getUserRepository(): UserRepository
    {
        return $this->userRepository;
    }

    public function getSmsCodeRepository(): SmsCodeRepository
    {
        return $this->smsCodeRepository;
    }

    public function getWorkflowRepository(): WorkflowRepository
    {
        return $this->workflowRepository;
    }

    public function getTaskRepository(): TaskRepository
    {
        return $this->taskRepository;
    }
}
