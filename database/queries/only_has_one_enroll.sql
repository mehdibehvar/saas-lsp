SELECT 
    users.id AS user_id,
    users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    lms_enrollments.progress_percent,
    lms_enrollments.last_log_date AS last_activity
FROM `users`
INNER JOIN lms_enrollments ON
	lms_enrollments.user_id=users.id
    AND lms_enrollments.entity_type='lms_products'
    AND lms_enrollments.entity_id = 21
LEFT JOIN lms_enrollments scEn ON
	scEn.user_id=users.id
    AND scEn.entity_type='lms_products'
    AND scEn.entity_id != 21
WHERE scEn.id IS NULL

ORDER BY DATE(lms_enrollments.last_log_date) DESC, lms_enrollments.progress_percent DESC;