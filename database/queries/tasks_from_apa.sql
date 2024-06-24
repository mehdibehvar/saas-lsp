SELECT
	lms_products.title,
	COUNT(DISTINCT(bpms_tasks.id)) AS cnt
FROM `bpms_tasks`
INNER JOIN users ON
	users.id=bpms_tasks.user_id
    AND (
        users.national_code IS NOT NULL
        OR
        EXISTS (
            SELECT 1
            FROM core_brand_supervisors
            WHERE core_brand_supervisors.user_id=users.id
        )
    )
INNER JOIN lms_products ON
	lms_products.id=bpms_tasks.entity_id
WHERE 1
GROUP BY lms_products.id;