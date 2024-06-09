SELECT *
FROM lms_enrollments
WHERE lms_enrollments.id = (
		SELECT MIN(LME.id)
    	FROM lms_enrollments AS LME
    	WHERE LME.user_id=lms_enrollments.user_id
    	ORDER BY LME.id ASC
    	LIMIT 1
	)
    AND lms_enrollments.entity_id=21
    AND EXISTS (
    	SELECT *
        FROM lms_enrollments AS LME_Special
        INNER JOIN lms_products ON
        	lms_products.id = LME_Special.entity_id
        	AND LME_Special.entity_type = 'lms_products'
        WHERE LME_Special.user_id = lms_enrollments.user_id
        	AND lms_products.price > 1100000
    );