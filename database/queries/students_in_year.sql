SELECT 
        users.email AS email,
        users.mobile AS mobile,
        (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS name,
        MIN(lms_enrollments.created_at) AS 'تاریخی که دانشجو شده است'
FROM `lms_enrollments`
INNER JOIN users ON
	users.id=lms_enrollments.user_id
    AND NOT EXISTS (
            SELECT 1
            FROM core_brand_supervisors
            WHERE core_brand_supervisors.user_id=users.id
        )
        AND users.national_code IS NULL
        AND (users.email IS NOT NULL OR users.mobile IS NOT NULL)
WHERE 1
GROUP BY users.id
HAVING DATE(MIN(lms_enrollments.created_at)) >= DATE(NOW() - INTERVAL 1 YEAR);