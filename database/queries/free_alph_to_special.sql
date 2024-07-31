SELECT 
	users.email AS email,
    users.mobile AS mobile,
    (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS name,
    (
    	SELECT 
            GROUP_CONCAT(
                'product_id: ',
                secondqr_product.id,
                ' - product_title: ',
                secondqr_product.title,
                ' - current_price: ',
                secondqr_product.price,
                ' - pay_amount: ',
                secondqr_enroll.pay_amount,
                ' - created_at: ',
                secondqr_enroll.created_at
                
                SEPARATOR ',\n \n '
            )
        FROM `lms_enrollments` AS secondqr_enroll
        INNER JOIN lms_products AS secondqr_product ON
            secondqr_product.id=secondqr_enroll.entity_id
            AND secondqr_enroll.entity_type='lms_products'
        WHERE secondqr_enroll.user_id=lms_enrollments.user_id
        	AND secondqr_enroll.id != lms_enrollments.id
    ) AS other_enrollments
FROM lms_enrollments
INNER JOIN users ON
	users.id=lms_enrollments.user_id
INNER JOIN lms_enrollments AS LME_Special ON
		LME_Special.entity_type = 'lms_products'
        AND LME_Special.user_id = lms_enrollments.user_id
        AND LME_Special.pay_amount>0
INNER JOIN lms_products ON
        	lms_products.id = LME_Special.entity_id
            AND lms_products.price > 1100000
WHERE lms_enrollments.id = (
		SELECT MIN(LME.id)
    	FROM lms_enrollments AS LME
    	WHERE LME.user_id=lms_enrollments.user_id
    	ORDER BY LME.id ASC
    	LIMIT 1
	)
    AND lms_enrollments.entity_id=120
    AND lms_enrollments.pay_amount=0
GROUP BY users.id

