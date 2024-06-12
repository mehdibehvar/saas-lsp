/* لیست تمامی یوزرهای فعال دوسال گذشته که  دوره متخصص ندارند. یعنی وبینارها و الفبا مهم نیست اگر داشته باشن  */

SELECT 
    users.id AS user_id,
    users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name
FROM `users`
    
LEFT JOIN lms_enrollments ON
    lms_enrollments.user_id=users.id
    AND lms_enrollments.entity_type='lms_products'
    AND lms_enrollments.entity_id != 21
    AND lms_enrollments.entity_id NOT IN (
        SELECT id
        FROM lms_products
        WHERE lms_products.type=20
    )

WHERE 
    (
        users.last_active_at >= (NOW() - INTERVAL 5 YEAR)
        OR users.last_login_at >= (NOW() - INTERVAL 5 YEAR)
        OR users.created_at >= (NOW() - INTERVAL 5 YEAR)
    ) AND
    (
        users.email  IS NOT NULL
        OR users.mobile IS NOT NULL
    )
    AND lms_enrollments.id IS NULL;