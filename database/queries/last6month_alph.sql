/* کل یوزر های الفبا در ۶ ماه پیش ایجاد شدن */

SELECT users.email AS email,
            users.mobile AS mobile,
            (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS name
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
WHERE DATE(lms_enrollments.created_at) >= DATE(NOW() - INTERVAL 6 MONTH)
	AND lms_enrollments.entity_id=21;