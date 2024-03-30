SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));

#ماکسیمم ۲ خرید محصول متخصص گفت کاربرانی که در ۵ سال اخیر فعال بودن

SELECT * FROM (
    SELECT
        users.id,
        users.mobile,
        (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
        COUNT(lms_enrollments.id) AS enroll_cnt
    FROM users
    INNER JOIN lms_enrollments
        ON lms_enrollments.user_id=users.id
    WHERE users.deleted_at IS NULL
        AND users.mobile IN (
            SELECT * FROM (
                SELECT users.mobile AS mobile
                FROM `users`
                WHERE 
                    (
                        users.last_active_at >= (NOW() - INTERVAL 5 YEAR)
                        OR users.last_login_at >= (NOW() - INTERVAL 5 YEAR)
                        OR users.created_at >= (NOW() - INTERVAL 5 YEAR)
                    ) AND
                    users.mobile IS NOT NULL
                    
            UNION ALL

                SELECT (CASE WHEN bpms_tasks.mobile IS NOT NULL THEN bpms_tasks.mobile ELSE users.mobile END) AS mobile
                FROM bpms_tasks
                    LEFT JOIN users ON
                        users.id=bpms_tasks.user_id
                WHERE
                    bpms_tasks.created_at >= (NOW() - INTERVAL 5 YEAR)
                    AND 
                        (
                            bpms_tasks.mobile IS NOT NULL
                            OR
                            users.mobile IS NOT NULL
                        )
            ) AS t
            GROUP BY mobile
        )
    GROUP BY users.mobile
    HAVING enroll_cnt<3

UNION ALL

    SELECT
        cms_hook_downloads.user_id AS id,
        cms_hook_downloads.mobile,
        cms_hook_downloads.name,
        0 AS enroll_cnt
    FROM cms_hook_downloads
    WHERE cms_hook_downloads.mobile IS NOT NULL
) AS ttt
GROUP BY ttt.mobile