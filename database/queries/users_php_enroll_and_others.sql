SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));

SELECT 
	lms_products.id AS product_id,
    lms_products.title AS product_title,
    lms_products.price AS current_price,
    lms_products.estimated_time AS entimated_time_to_finish,
    users.id AS user_id,
    users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    lms_enrollments.pay_amount,
    lms_enrollments.created_at,
    lms_enrollments.last_log_date,
    lms_enrollments.progress_percent,
    (
    	SELECT 
            GROUP_CONCAT(
                'product_id: ',
                secondqr_product.id,
                ' - product_title: ',
                secondqr_product.title,
                ' - current_price: ',
                secondqr_product.price,
                ' - entimated_time_to_finish: ',
                secondqr_product.estimated_time,
                ' - pay_amount: ',
                secondqr_enroll.pay_amount,
                ' - created_at: ',
                secondqr_enroll.created_at,
                ' - last_log_date: ',
                secondqr_enroll.last_log_date,
                ' - progress_percent: ',
                secondqr_enroll.progress_percent
                
                SEPARATOR ',\n \n '
            )
        FROM `lms_enrollments` AS secondqr_enroll
        INNER JOIN lms_products AS secondqr_product ON
            secondqr_product.id=secondqr_enroll.entity_id
            AND secondqr_enroll.entity_type='lms_products'
        WHERE secondqr_enroll.user_id=lms_enrollments.user_id
        	AND secondqr_enroll.id != lms_enrollments.id
    ) AS other_enrollments
FROM `lms_enrollments`
INNER JOIN lms_products ON
	lms_products.id=lms_enrollments.entity_id
    AND lms_enrollments.entity_type='lms_products'
    AND lms_products.title LIKE '%php%'
INNER JOIN users ON
	users.id=lms_enrollments.user_id
WHERE 1

GROUP BY users.id
ORDER BY DATE(lms_enrollments.last_log_date) DESC, lms_enrollments.progress_percent DESC;