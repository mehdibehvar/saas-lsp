	SELECT  users.email AS email,
            users.mobile AS mobile,
            (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS name
    FROM `users`
    WHERE 
        (
            users.last_active_at >= (NOW() - INTERVAL 1 YEAR)
        	OR users.last_login_at >= (NOW() - INTERVAL 1 YEAR)
        	OR users.created_at >= (NOW() - INTERVAL 1 YEAR)
        )
    	AND NOT EXISTS (
            SELECT 1
            FROM core_brand_supervisors
            WHERE core_brand_supervisors.user_id=users.id
        )
        AND users.national_code IS NULL
        AND (users.email IS NOT NULL OR users.mobile IS NOT NULL);