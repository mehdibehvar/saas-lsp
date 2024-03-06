SELECT
    users.id,
	users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    COUNT(lms_enrollments.id) AS enroll_cnt
FROM users
INNER JOIN lms_enrollments
    ON lms_enrollments.user_id=users.id
INNER JOIN lms_products
        	ON lms_products.id=lms_enrollments.entity_id
        	AND lms_enrollments.entity_type='lms_products'
        	AND lms_products.title LIKE '%متخصص%'
            AND lms_products.title NOT LIKE '%وبینار%'
            AND lms_products.title NOT LIKE '%webinar%'
            AND lms_products.title NOT LIKE '%پرسش%'
            AND lms_products.title NOT LIKE '%پاسخ%'
WHERE users.deleted_at IS NULL
GROUP BY users.id
HAVING enroll_cnt>1
ORDER BY enroll_cnt DESC;