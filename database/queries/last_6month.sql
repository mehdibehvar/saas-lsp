/* تمام یوزر های ۶ ماه گذشته ایجاد شدن و دوره خریدن */

SELECT users.email,
	users.mobile,
    (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS name
FROM `users`
WHERE DATE(users.created_at) >= DATE(NOW() - INTERVAL 6 MONTH)
	AND EXISTS (
    	SELECT 1
        FROM lms_enrollments
        WHERE lms_enrollments.user_id=users.id
        	AND lms_enrollments.entity_id NOT IN (86,89,91)
    )
    AND NOT EXISTS (
    	SELECT 1
        FROM core_brand_supervisors
        WHERE core_brand_supervisors.user_id=users.id
    )
    AND users.national_code IS NULL
    AND (users.email IS NOT NULL OR users.mobile IS NOT NULL);