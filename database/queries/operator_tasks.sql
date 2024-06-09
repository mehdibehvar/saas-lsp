SELECT
   users.real_name AS 'اپراتور',
   bpms_tasks.id AS 'شناسه تسک',
   bpms_tasks.mobile AS 'موبایل کاربر',
   bpms_tasks.email AS 'ایمیل کاربر',
   bpms_tasks.full_name,
   (
   	CASE WHEN
       	bpms_tasks.current_state_position = 'start'
       THEN 'سرنخ'
       ELSE 'در حال مذاکره'
    END
   ) AS 'وضعیت',
   bpms_tasks.priority AS 'میزان اهمیت',
   bpms_tasks.created_at AS 'زمان ایجاد تسک',
   lms_products.title AS 'دوره مرتبط',
   lms_products.price AS 'قیمت دوره',
   (
    	SELECT 
            GROUP_CONCAT(
                'نتیجه: ',
                bpms_followups.result
                
                SEPARATOR ',\n \n '
            )
        FROM bpms_followups
        WHERE bpms_followups.task_id=bpms_tasks.id
    ) AS 'پیگیری‌های انجام شده'
FROM
   `bpms_tasks` 
   INNER JOIN
      users 
      ON users.id = bpms_tasks.owner_id
   LEFT JOIN lms_products ON
   		lms_products.id=bpms_tasks.entity_id
        AND bpms_tasks.entity_type = 'lms_products'
WHERE
   bpms_tasks.deleted_at IS NULL
   AND bpms_tasks.state_id IN (
        	SELECT id
            FROM bpms_workflow_states
            WHERE bpms_workflow_states.position IN ('start', 'middle')
        )
   AND DATE(bpms_tasks.next_followup_date) BETWEEN DATE(NOW()) AND DATE(NOW() + INTERVAL 7 DAY)
   AND bpms_tasks.owner_id=
GROUP BY bpms_tasks.id
ORDER BY
   `bpms_tasks`.`created_at` DESC;