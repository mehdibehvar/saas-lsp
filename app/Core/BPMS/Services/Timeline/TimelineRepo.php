<?php

namespace App\Core\BPMS\Services\Timeline;

use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use Illuminate\Database\Connection as DB;

class TimelineRepo
{
    public function __construct(private readonly DB $database)
    {
    }

    public function provideDoneTasksDataForEachLevels(string $workflowType, int $ownerId)
    {
        $finalStates = WorkflowState::query()
            ->whereIn('position', StatePosition::finals())
            ->pluck('id')->toArray();

        return $this->getResult($workflowType, $ownerId, $finalStates);
    }

    public function provideOpenTasksDataForEachLevels(string $workflowType, int $ownerId)
    {
        $openStates = WorkflowState::query()
            ->whereNotIn('position', StatePosition::finals())
            ->pluck('id')->toArray();

        return $this->getResult($workflowType, $ownerId, $openStates);
    }

    protected function getQuery(string $workflowType, int $ownerId, array $states): string
    {
        $cases = implode(",\n", self::getCasesPartQuery());
        $states = implode(',', $states);

        return "select
                    $cases
                    from `bpms_tasks`
                    where
                      exists (
                        select * from `bpms_workflows`
                        where
                          `bpms_tasks`.`workflow_id` = `bpms_workflows`.`id`
                          and `type` = '$workflowType'
                          and `bpms_workflows`.`deleted_at` is null
                      )
                      and `state_id` in ($states)
                      and `owner_id` = $ownerId
                      and `bpms_tasks`.`deleted_at` is null;";
    }

    protected function getCasesPartQuery(): array
    {
        $timelineLevels = array_reverse(TimelineLevel::cases());
        $cases = [];
        foreach ($timelineLevels as $level) {
            if ($level->isDelayed()) {
                $now = now()->startOfDay();
                $cases[] = "
                    count(CASE WHEN
                        (
                            `next_followup_date` is not null
                            and date(`next_followup_date`) < '$now'
                        )
                        or (
                            `next_followup_date` is null
                            and `last_followup_date` < '$now'
                        )
                     THEN id END) as `$level->value`
                ";
                continue;
            }
            $dateRange = $level->dateRange();
            if (is_null($dateRange)) {
                $all = TimelineLevel::All->value;
                $cases[] = "count(*) as `$all`";
                continue;
            }

            $cases[] = "
                count(CASE WHEN
                    (
                        `next_followup_date` is not null
                        and `next_followup_date` between '$dateRange->start' and '$dateRange->end'
                    )
                    or (
                        `next_followup_date` is null
                        and `last_followup_date` between '$dateRange->start' and '$dateRange->end'
                    )
                 THEN id END ) as `$level->value`
            ";
        }

        return $cases;
    }

    protected function getResult(string $workflowType, int $ownerId, array $states): array
    {
        $sqlQuery = $this->getQuery($workflowType, $ownerId, $states);
        $result = $this->database->select($sqlQuery);

        return (array)reset($result);
    }
}
