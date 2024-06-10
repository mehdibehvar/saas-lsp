; /* لیست تمامی دانشجویانی که فقط در دوره الفبا در بازه زمانی خاصی شرکت کرده اند و دوره متخصص دیگری ثبت نام نکردن(ممکنه وبینار ثبت نام کرده باشن که مهم نیست) */

SELECT 
    users.id AS user_id,
    users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    lms_enrollments.progress_percent,
    lms_enrollments.last_log_date AS last_activity,
    COUNT(DISTINCT(lms_enrollments.id)) AS cnt
FROM `users`
INNER JOIN lms_enrollments ON
	lms_enrollments.user_id=users.id
    AND lms_enrollments.entity_type='lms_products'
    AND lms_enrollments.entity_id = 21
LEFT JOIN lms_enrollments AS SECen ON
	SECen.user_id=users.id
    AND SECen.entity_type='lms_products'
    AND SECen.entity_id != 21
	AND SECen.entity_id NOT IN (
    	SELECT id
        FROM lms_products
        WHERE lms_products.type=20
    )
WHERE SECen.id IS NULL
	AND DATE(lms_enrollments.created_at) BETWEEN DATE(NOW() - INTERVAL 30 day) AND DATE(NOW())
GROUP BY lms_enrollments.user_id

ORDER BY DATE(lms_enrollments.last_log_date) DESC, lms_enrollments.progress_percent DESC;