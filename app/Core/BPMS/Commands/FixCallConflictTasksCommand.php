<?php

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class FixCallConflictTasksCommand extends Command
{
    protected $signature = 'task:fix-call-conflict';

    protected $description = "Synchronizing the owners of a user's tasks";

    private ProgressBar $progressBar;

    private int $updatedTasksCount = 0;

    public function __construct(
        private readonly WorkflowRepository $workflowRepository,
        private readonly TaskRepository     $taskRepository,
        private readonly UserRepository     $userRepository,
    ) {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $chunk = 25;
        $i = 0;
        $this->progressBar->start($this->getTotalCount());
        while (true) {
            $initialData = $this->getChunkedData($chunk, $chunk * $i);
            if (empty($initialData)) {
                break;
            }

            foreach ($initialData as $data) {
                $this->handleData($data);
                $this->progressBar->advance();
            }
            $i++;
        }

        $this->info(' ');
        $this->info("{$this->updatedTasksCount} Tasks was updated");
    }

    private function getQueries(): array
    {
        return [
            'userIdQuery' => "
                SELECT 'user_id' AS identifier_type,
                       user_id AS identifier,
                       COUNT(id) AS task_count,
                       GROUP_CONCAT(id) AS task_ids,
                       GROUP_CONCAT(owner_id) AS owner_ids
                FROM bpms_tasks
                WHERE current_state_position NOT LIKE '%final%'
                  AND user_id IS NOT NULL
                  AND deleted_at IS NULL
                  AND EXISTS(
                    SELECT * FROM `bpms_workflows`
                    WHERE
                      `bpms_tasks`.`workflow_id` = `bpms_workflows`.`id`
                      AND `fix_call_conflict` = 1
                  )
                GROUP BY user_id
                HAVING task_count > 1
                   AND COUNT(DISTINCT owner_id) > 1
            ",
            'mobileQuery' => "
                SELECT 'mobile' AS identifier_type,
                       mobile AS identifier,
                       COUNT(id) AS task_count,
                       GROUP_CONCAT(id) AS task_ids,
                       GROUP_CONCAT(owner_id) AS owner_ids
                FROM bpms_tasks
                WHERE current_state_position NOT LIKE '%final%'
                  AND mobile IS NOT NULL
                  AND deleted_at IS NULL
                  AND EXISTS(
                    SELECT * FROM `bpms_workflows`
                    WHERE
                      `bpms_tasks`.`workflow_id` = `bpms_workflows`.`id`
                      AND `fix_call_conflict` = 1
                  )
                GROUP BY mobile
                HAVING task_count > 1
                   AND COUNT(DISTINCT owner_id) > 1
            ",
            'emailQuery' => "
                SELECT 'email' AS identifier_type,
                       email AS identifier,
                       COUNT(id) AS task_count,
                       GROUP_CONCAT(id) AS task_ids,
                       GROUP_CONCAT(owner_id) AS owner_ids
                FROM bpms_tasks
                WHERE current_state_position NOT LIKE '%final%'
                  AND email IS NOT NULL
                  AND deleted_at IS NULL
                  AND EXISTS(
                    SELECT * FROM `bpms_workflows`
                    WHERE
                      `bpms_tasks`.`workflow_id` = `bpms_workflows`.`id`
                      AND `fix_call_conflict` = 1
                  )
                GROUP BY email
                HAVING task_count > 1
                   AND COUNT(DISTINCT owner_id) > 1
            ",
        ];
    }

    private function findTopOwnerIdForUser(mixed $data): ?int
    {
        $topOwner = Followup::query()
            ->selectRaw('created_by, count(id) as followup_count')
            ->whereNotIn('type', [FollowupType::AutoAction, FollowupType::Dispatch, FollowupType::TaskChanges])
            ->whereNotNull('created_by')
            ->whereHas('task', function (Builder $query) use ($data) {
                $query->where($data->identifier_type, '=', $data->identifier);
            })
            ->groupBy('created_by')
            ->orderByDesc('followup_count')
            ->first();

        return $topOwner?->created_by;
    }

    private function findFirstOwnerIdForUser(array $taskIds): ?int
    {
        return Task::query()
            ->whereIn('id', $taskIds)
            ->whereNotIn('owner_id', $this->workflowRepository->allWorkflowManagerIds())
            ->whereNotNull('owner_id')
            ->whereHas('followups', function (Builder $query) {
                $query->whereNotIn('type', [FollowupType::AutoAction, FollowupType::Dispatch, FollowupType::TaskChanges]);
            })
            ->orderByDesc('created_at')
            ->select(['owner_id'])
            ->first()
            ?->owner_id;
    }

    private function findOwnerId(mixed $data, array $taskIds): ?int
    {
        $finalOwnerId = $this->findTopOwnerIdForUser($data);
        if (null === $finalOwnerId) {
            $finalOwnerId = $this->findFirstOwnerIdForUser($taskIds);
        }

        return $finalOwnerId;
    }

    private function hasMultipleOwner(object $data): bool
    {
        $uniqueOwnerIds = array_unique(explode(',', $data->owner_ids));

        return count($uniqueOwnerIds) > 1;
    }

    private function handleData(object $data): void
    {
        if (! $this->hasMultipleOwner($data)) {
            return;
        }
        $taskIds = explode(',', $data->task_ids);
        $finalOwnerId = $this->findOwnerId($data, $taskIds);
        if (null === $finalOwnerId) {
            return;
        }

        $this->updateTasksOwner(
            $taskIds,
            $this->userRepository->find($finalOwnerId)
        );
    }

    private function updateTasksOwner(array $taskIds, User $owner): void
    {
        $tasks = Task::query()
            ->whereIn('id', $taskIds)
            ->whereNotNull('owner_id')
            ->get();
        /** @var Task $task */
        foreach ($tasks as $task) {
            $followupDTO         = new FollowupDTO(FollowupType::Refer);
            $followupDTO->result = trans('bpms::fix-call-conflict.followup_description', [
                'owner' => $owner->full_name
            ]);
            $followupDTO->nextFollowupDate = $task->next_followup_date;
            $followupDTO->referToId        = $owner->id;
            $followup                      = $task->prepareFollowup($followupDTO);
            $followup->save();

            $task->owner_id = $owner->id;
            $task->save();
            $this->updatedTasksCount += count($taskIds);
        }
    }

    private function getChunkedData(int $chunk, float $offset): array
    {
        $concatQuery = implode("\n UNION ALL \n", $this->getQueries());
        $chunkedQuery = "SELECT * FROM ({$concatQuery}) as combined_results LIMIT {$chunk} OFFSET {$offset}";

        return DB::select($chunkedQuery);
    }

    private function getTotalCount(): int
    {
        $concatQuery = implode("\n UNION ALL \n", $this->getQueries());
        $query = "SELECT COUNT(*) as count FROM ({$concatQuery}) as combined_results";

        $result = DB::select($query);

        return $result[0]->count;
    }
}
