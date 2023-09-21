<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class CRMDataMigrator extends Command
{
    protected $signature = 'migrate:crm';

    protected $description = 'Migrate all crm data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating crm data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $bpmTasksCount = DB::connection('migration_source_db')->table('bpm_tasks')->count();
        $bpmActionsCount = DB::connection('migration_source_db')->table('bpm_actions')->count();
        $progressBar->start(($bpmTasksCount + $bpmActionsCount));
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("CRM data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        // Sale tasks
        DB::connection('migration_source_db')->table('bpm_tasks')->where('workflow_id', 1)->orderBy('id')->chunk(100, function ($tasks) use ($progressBar) {
            foreach ($tasks as $task) {
                $task = $this->mapOldTaskSchemaToNew($task);

                $this->persistTaskDataToNewSchema($task);

                $progressBar->advance();
            }
        });

        DB::connection('migration_source_db')->table('bpm_actions')->orderBy('id')->chunk(100, function ($actions) use ($progressBar) {
            foreach ($actions as $action) {
                $action = $this->mapOldActionsSchemaToNew($action);

                $this->persistActionDataToNewSchema($action);

                $progressBar->advance();
            }
        });
    }

    private function mapOldTaskSchemaToNew($task): array
    {
        return [
            'id' => $task->id,
            'created_by' => ($task->creator_id == 0) ? null : $task->creator_id,
            'owner_id' => $task->owner_id,
            'workflow_id' => $task->workflow_id,
            'state_id' => $this->convertWorkflowState($task->workflow_state_id),
            'user_id' => $task->user_id,
            'mobile' => $task->mobile,
            'email' => trim($task->email),
            'full_name' => $task->full_name,
            'current_state_position' => $this->convertWorkflowFinalStatus($task->workflow_final_status, $task->workflow_state_id),
            'description' => $task->description,
            'priority' => $this->convertPriority($task->priority),
            'failure_reasons' => $task->failure_reason,
            'variable_values' => $task->vars, // convert json
            'payload' => $this->convertPayload($task),
            'payment_id' => null, // check this
            'paid_at' => $task->paid_at,
            'income' => $task->income,
            'seconds_to_done' => $task->seconds_to_win,
            'followup_count' => $task->count_actions_to_win,
            'current_success_probability' => $task->success_probability,
            'last_followup_date' => $task->last_action_date,
            'next_followup_date' => $task->next_action_date,
            'entity_type' => !is_null($task->product_id) ? 'lms_products' : null,
            'entity_id' => $task->product_id,
//            'must_done_at' => $task->
//            'finalized_at' =>
            'updated_at' => $task->updated_at,
            'created_at' => $task->created_at,
        ];
    }

    private function mapOldActionsSchemaToNew($action): array
    {
        $nextActionDate = $action->next_action_date;
        if (is_null($nextActionDate)) {
            $nextActionDate = DB::connection('migration_source_db')
                ->table('bpm_actions')
                ->where('crm_task_id', $action->crm_task_id)
                ->orderByDesc('id')
                ->first()
                ?->next_action_date;
        }

        if (is_null($nextActionDate)) {
            $nextActionDate = DB::connection('migration_source_db')
                ->table('bpm_tasks')
                ->find($action->crm_task_id)
                ?->created_at;
        }

        return [
            'id' => $action->id,
            'created_by' => $action->owner_id,
            'task_id' => $action->crm_task_id,
            'current_state_id' => $action->current_workflow_state,
            'next_state_id' => $action->next_workflow_state,
//            'refer_to_id' => $action->owner_id,
            'type' => 'followup',
            'channel' => $this->convertActionChannelType($action->type),
            'payload' => json_encode([]),
            'success_probability' => $action->satisfaction_rate,
            'result' => $action->result,
            'next_followup_date' => $nextActionDate,
            'updated_at' => $action->updated_at,
            'created_at' => $action->created_at,
        ];
    }

    private function persistTaskDataToNewSchema(array $task): void
    {
        try {
            $taskId = $task['id'];
            $existedTask = Task::find($taskId);
            if ($existedTask) {
                if (!is_null($existedTask->entity_id) and !is_null($existedTask->entity_type)) {
                    return;
                }
            }

            unset($task['id']);
            $attributes = [
                'id' => $taskId,
            ];

            if (isset($task['user_id']) and !is_null($task['user_id'])) {
                $attributes['user_id'] = $task['user_id'];
            }

            DB::table('bpms_tasks')->updateOrInsert($attributes, [
                'current_state_position' => $task['current_state_position'],
                'entity_type' => $task['entity_type'],
                'entity_id' => $task['entity_id'],
            ]);
        } catch (\Exception $exception) {
            dump(($task['user_id'] ?? null));
            dd(
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine(),
                $exception->getCode()
            );
        }
    }

    private function persistActionDataToNewSchema($action): void
    {
        try {
            DB::table('bpms_followups')->insertOrIgnore($action);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function convertWorkflowState($state): int
    {
        return match ($state) {
            1 => 1, // lead
            2 => 2, // negotiation
            3 => 3, // offer-sent
            4 => 4, // successful
            18, 19, 7 => 5 // unsuccessful
        };
    }

    private function convertWorkflowFinalStatus($finalStatus, $workflowStateId): ?string
    {
        return match ($finalStatus) {
            1 => 'start',
            2 => 'middle',
            3 => 'final-failed',
            4 => 'final-success',
            5 => 'final-closed',
            null => $this->convertWorkflowStateIdToPositionStatus($workflowStateId),
        };
    }

    private function convertPriority($priority): string
    {
        return match ($priority) {
            0 => 'emergency',
            1 => 'high',
            2 => 'medium',
            3 => 'low',
        };
    }

    private function convertPayload($task): string
    {
        return json_encode([
            'ip' => $task->ip,
            'source' => $task->source,
            'source_description' => $task?->source_description ?? null,
            'awareness_method' => $task->awareness_method,
        ]);
    }

    private function convertActionChannelType($type): string
    {
        return match ($type) {
            1 => 'call',
            2 => 'sms',
            4 => 'instagram',
            5 => 'whatsapp',
            6 => 'telegram',
            7 => 'linkedin', // missed
            8, 3 => 'face2face', // meeting, onsite
        };
    }

    private function convertWorkflowStateIdToPositionStatus($workflowStateId)
    {
        return WorkflowState::find($workflowStateId)->position->value;
    }
}
