SELECT 
    SEC_TO_TIME(
        MIN(
            TIME_TO_SEC(
                TIMEDIFF(
                    FIRST_LME_Special.created_at,
                    lms_enrollments.created_at
                )
            )
        )
    ) AS min_timediff,
    SEC_TO_TIME(
        AVG(
            TIME_TO_SEC(
                TIMEDIFF(
                    FIRST_LME_Special.created_at,
                    lms_enrollments.created_at
                )
            )
        )
    ) AS avg_timediff,
    SEC_TO_TIME(
        MAX(
            TIME_TO_SEC(
                TIMEDIFF(
                    FIRST_LME_Special.created_at,
                    lms_enrollments.created_at
                )
            )
        )
    ) AS max_timediff
FROM lms_enrollments
INNER JOIN lms_enrollments AS FIRST_LME_Special ON
		FIRST_LME_Special.entity_type = 'lms_products'
        AND FIRST_LME_Special.user_id = lms_enrollments.user_id
        AND FIRST_LME_Special.id = (
        	SELECT MIN(FLME.id)
            FROM lms_enrollments AS FLME
                INNER JOIN lms_products ON
                    lms_products.id = FLME.entity_id
                    AND lms_products.price > 1100000
            WHERE FLME.user_id=FIRST_LME_Special.user_id
            		AND FLME.entity_id != 21
            LIMIT 1
        )
WHERE lms_enrollments.id = (
		SELECT MIN(LME.id)
    	FROM lms_enrollments AS LME
    	WHERE LME.user_id=lms_enrollments.user_id
    	ORDER BY LME.id ASC
    	LIMIT 1
	)
    AND lms_enrollments.entity_id=21;