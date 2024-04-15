SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));

SELECT
   users.email,
   users.real_name,
    COUNT(DISTINCT(bpms_tasks.id)) AS total_tasks,
    SUM(
    	CASE WHEN bpms_tasks.state_id IN (
        	SELECT id
            FROM bpms_workflow_states
            WHERE bpms_workflow_states.position IN ('start', 'middle')
        )
        THEN 1
        ELSE 0
        END
    ) AS open_tasks
FROM
   `bpms_tasks` 
   INNER JOIN
      users 
      ON users.id = bpms_tasks.owner_id 
WHERE
   bpms_tasks.deleted_at IS NULL
GROUP BY
   bpms_tasks.owner_id
HAVING open_tasks>0
ORDER BY
   `total_tasks` DESC;