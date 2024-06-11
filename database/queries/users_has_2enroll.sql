/* لیست همه دانشجویانی که در دو دوره مشخص به صورت همزمان شرکت کردند( مشترکات یکبار آورده شود) */

SELECT 
    users.id AS user_id,
    users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    MAX(lms_enrollments.last_log_date) AS last_activity,
    COUNT(DISTINCT(lms_enrollments.id)) AS cnt
FROM `lms_enrollments`
INNER JOIN users ON
	lms_enrollments.user_id=users.id
    AND lms_enrollments.entity_type='lms_products'
    AND lms_enrollments.entity_id IN (1,12)
WHERE 1
GROUP BY lms_enrollments.user_id
HAVING cnt >= 2

ORDER BY DATE(lms_enrollments.last_log_date) DESC, lms_enrollments.progress_percent DESC;