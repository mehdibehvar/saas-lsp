SELECT 
	COUNT(lms_products.id) AS cnt,
	SUM(lms_products.price) AS total
FROM lms_enrollments
INNER JOIN lms_enrollments AS LME_Special ON
		LME_Special.entity_type = 'lms_products'
        AND LME_Special.user_id = lms_enrollments.user_id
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
    AND lms_enrollments.entity_id=21;