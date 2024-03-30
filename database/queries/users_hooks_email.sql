SELECT
    users.id,
	users.email,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    COUNT(lms_enrollments.id) AS enroll_cnt
FROM users
INNER JOIN lms_enrollments
    ON lms_enrollments.user_id=users.id
WHERE users.deleted_at IS NULL
GROUP BY users.email
HAVING enroll_cnt<3

UNION

SELECT
	cms_hook_downloads.user_id AS id,
    cms_hook_downloads.email,
    cms_hook_downloads.name,
    0 AS enroll_cnt
FROM cms_hook_downloads
WHERE cms_hook_downloads.email IS NOT NULL
	AND cms_hook_downloads.email NOT IN(
    	SELECT
            users.email
        FROM users
        INNER JOIN lms_enrollments
            ON lms_enrollments.user_id=users.id
        WHERE users.deleted_at IS NULL
        GROUP BY users.email
        HAVING COUNT(lms_enrollments.id)<3
    )