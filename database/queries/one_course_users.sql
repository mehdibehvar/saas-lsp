/* کل یوزر های تک دوره ای متخصص */

SELECT users.email,
	users.mobile,
    (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS name,
    COUNT(DISTINCT(lms_enrollments.id)) AS cnt
FROM `users`
INNER JOIN lms_enrollments ON
	lms_enrollments.user_id = users.id
    AND lms_enrollments.id NOT IN (86,89,91)
INNER JOIN lms_products ON
	lms_products.price>1100000
WHERE NOT EXISTS (
    	SELECT 1
        FROM core_brand_supervisors
        WHERE core_brand_supervisors.user_id=users.id
    )
    AND users.national_code IS NULL
    AND (users.email IS NOT NULL OR users.mobile IS NOT NULL)
GROUP BY users.id
HAVING cnt=1