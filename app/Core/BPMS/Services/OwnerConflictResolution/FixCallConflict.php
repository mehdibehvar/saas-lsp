<?php

namespace App\Core\BPMS\Services\OwnerConflictResolution;

use App\Core\BPMS\DTOs\UserIdentifierDTO;
use App\Core\BPMS\Services\OwnerFinder\OwnerFinder;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class FixCallConflict
{
    private array $updatedTaskIds = [];

    private bool $cliMode = false;

    private ?ProgressBar $progressBar = null;

    public function __construct(
        private readonly UpdateTasksOwner $updateTasksOwner,
        private readonly OwnerFinder      $ownerFinder,
        private readonly UserRepository   $userRepository,
    ) {
    }

    public function fix(): int
    {
        $chunk = 25;
        $i = 0;
        if ($this->cliMode) {
            $this->progressBar->start(FixCallConflictRepo::getTotalCount());
        }
        while (true) {
            $initialData = FixCallConflictRepo::getChunkedData($chunk, $chunk * $i);
            if (empty($initialData)) {
                break;
            }

            foreach ($initialData as $data) {
                $this->handleData($data);
                if ($this->cliMode) {
                    $this->progressBar->advance();
                }
            }
            $i++;
        }

        return count(
            array_unique($this->updatedTaskIds)
        );
    }

    public function inCliMode(): self
    {
        $this->progressBar = new ProgressBar(new ConsoleOutput());
        $this->cliMode = true;

        return $this;
    }

    private function handleData(object $data): void
    {
        if (! $this->hasMultipleOwner($data)) {
            return;
        }
        $taskIds = explode(',', $data->task_ids);
        $owner = $this->findOwner($data);
        if (null === $owner) {
            return;
        }

        $this->updatedTaskIds = array_unique(
            array_merge(
                $this->updatedTaskIds,
                $this->updateTasksOwner->update($taskIds, $owner)
            )
        );
    }

    private function hasMultipleOwner(object $data): bool
    {
        $uniqueOwnerIds = array_unique(explode(',', $data->owner_ids));

        return count($uniqueOwnerIds) > 1;
    }

    private function findOwner(object $data): ?User
    {
        $userIdentifier = new UserIdentifierDTO($data->identifier_type, $data->identifier);
        $ownerId = $this->ownerFinder->find([$userIdentifier])?->ownerId;
        if (null === $ownerId) {
            return null;
        }

        return $this->userRepository
            ->newQuery()
            ->where('id', '=', $ownerId)
            ->first();
    }
}
