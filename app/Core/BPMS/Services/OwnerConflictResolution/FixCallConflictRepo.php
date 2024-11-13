<?php

namespace App\Core\BPMS\Services\OwnerConflictResolution;

use Illuminate\Support\Facades\DB;

class FixCallConflictRepo
{
    public static function getChunkedData(int $chunk, float $offset): array
    {
        $concatQuery = self::getConcatQueries();
        $chunkedQuery = "SELECT * FROM ({$concatQuery}) as combined_results LIMIT {$chunk} OFFSET {$offset}";

        return DB::select($chunkedQuery);
    }

    public static function getTotalCount(): int
    {
        $concatQuery = self::getConcatQueries();
        $query = "SELECT COUNT(*) as count FROM ({$concatQuery}) as combined_results";

        $result = DB::select($query);

        return $result[0]->count;
    }

    private static function getQueries(): array
    {
        return [
            'userIdQuery' => "
                SELECT 'user_id' AS identifier_type,
                       user_id AS identifier,
                       COUNT(id) AS task_count,
                       GROUP_CONCAT(id) AS task_ids,
                       GROUP_CONCAT(owner_id) AS owner_ids
                FROM `bpms_tasks`
                WHERE current_state_position NOT LIKE '%final%'
                  AND pinned = 0
                  AND user_id IS NOT NULL
                  And user_id <> ''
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
                FROM `bpms_tasks`
                WHERE current_state_position NOT LIKE '%final%'
                  AND pinned = 0
                  AND mobile IS NOT NULL
                  And mobile <> ''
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
                FROM `bpms_tasks`
                WHERE current_state_position NOT LIKE '%final%'
                  AND pinned = 0
                  AND email IS NOT NULL
                  And email <> ''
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

    private static function getConcatQueries(): string
    {
        return implode("\n UNION ALL \n", self::getQueries());
    }
}
