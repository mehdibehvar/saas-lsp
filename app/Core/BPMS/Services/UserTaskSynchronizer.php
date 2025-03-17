<?php

namespace App\Core\BPMS\Services;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;

class UserTaskSynchronizer
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly TaskRepository $taskRepository,
    ) {
    }

    /**
     * @throws ProformaException
     */
    public function fetch(string $mobile): User
    {
        if (!is_valid_mobile($mobile)) {
            throw ProformaException::invalidMobile();
        }

        $user = $this->userRepository->findByMobile($mobile);
        if ($user) {
            return $user;
        }

        $task = $this->findTask($mobile);
        $user = $this->userRepository
            ->createFromMobile($mobile, $task->full_name ?? null);
        $this->updateTaskUserId($user , $task);

        return $user;
    }

    private function findTask(string $mobile): ?Task
    {
        return $this->taskRepository
            ->where('mobile', $mobile)
            ->first();
    }

    private function updateTaskUserId(mixed $user, ?Task $task): void
    {
        if (null === $task) {
            return;
        }

        $task->user_id = $user->id;
        $task->save();
    }
}
