<?php

namespace App\Modules\Migration\DataMigrator;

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
            'created_by' => $task->creator_id,
            'owner_id' => $task->owner_id,
            'workflow_id' => $task->workflow_id,
            'state_id' => $this->convertWorkflowState($task->workflow_state_id),
            'user_id' => $task->user_id,
            'mobile' => $task->mobile,
            'email' => $task->email,
            'full_name' => $task->full_name,
            'current_state_position' => $this->convertWorkflowFinalStatus($task->workflow_final_status),
            'description' => $task->description,
            'priority' => $this->convertPriority($task->priority),
            'failure_reasons' => $task->failure_reason,
            'variable_values' => $task->var, // convert json
            'payload' => $this->convertPayload($task),
            'payment_id' => $task->cart_id, // check this
            'paid_at' => $task->paid_at,
            'income' => $task->income,
            'seconds_to_done' => $task->seconds_to_win,
            'followup_count' => $task->count_actions_to_win,
            'current_success_probability' => $task->success_probability,
            'last_followup_date' => $task->last_action_date,
            'next_followup_date' => $task->next_action_date,
//            'must_done_at' => $task->
//            'finalized_at' =>
            'updated_at' => $task->updated_at,
            'created_at' => $task->created_at,
        ];
    }

    private function mapOldActionsSchemaToNew($action): array
    {
        return [
            'id' => $action->id,
//            'owner_id' => ,
            'task_id' => $action->crm_task_id,
//            'current_state_id' => ,
//            'next_state_id' => ,
//            'refer_to_id' => ,
//            'type' => $action,
//            'channel' => ,
//            'payload' => ,
//        'success_probability' => ,
//        'result' => ,
//        'next_followup_date' => ,
            'updated_at' => $action->updated_at,
            'created_at' => $action->created_at,
        ];
    }

    private function persistTaskDataToNewSchema(array $task): void
    {

    }

    private function persistActionDataToNewSchema($action): void
    {

    }

    private function convertWorkflowState($state): int
    {
        return match ($state) {
            1 => 1, // lead
            2 => 2, // negotiation
            3 => 3, // offer-sent
            4 => 4, // successful
            18, 19 => 5 // unsuccessful
        };
    }

    private function convertWorkflowFinalStatus($finalStatus): string
    {
        return match ($finalStatus) {
            1 => 'start',
            2 => 'middle',
            3 => 'final-failed',
            4 => 'final-success',
            5 => 'final-closed',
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
            'source_description' => $task?->source_description,
            'awareness_method' => $task->awareness_method,
        ]);
    }
}
