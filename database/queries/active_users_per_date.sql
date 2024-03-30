SELECT * FROM (
    SELECT users.email AS email
    FROM `users`
    WHERE 
        (
            users.last_active_at >= (NOW() - INTERVAL 5 YEAR)
        	OR users.last_login_at >= (NOW() - INTERVAL 5 YEAR)
        	OR users.created_at >= (NOW() - INTERVAL 5 YEAR)
        ) AND
    	users.email IS NOT NULL
    

UNION ALL
    
    SELECT core_comments.author_email AS email
    FROM core_comments
    WHERE
    	core_comments.created_at >= (NOW() - INTERVAL 5 YEAR)
    	AND core_comments.author_email IS NOT NULL

UNION ALL
    
    SELECT (CASE WHEN bpms_tasks.email IS NOT NULL THEN bpms_tasks.email ELSE users.email END) AS email
    FROM bpms_tasks
    	LEFT JOIN users ON
    		users.id=bpms_tasks.user_id
    WHERE
    	bpms_tasks.created_at >= (NOW() - INTERVAL 5 YEAR)
		AND 
    		(
            	bpms_tasks.email IS NOT NULL
                OR
                users.email IS NOT NULL
			)
) AS t
GROUP BY email;