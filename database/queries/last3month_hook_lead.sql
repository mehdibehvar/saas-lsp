SELECT name,
	email
FROM `cms_hook_downloads`
WHERE DATE(cms_hook_downloads.created_at) >= DATE(NOW() - INTERVAL 4 MONTH)
	AND email IS NOT NULL
GROUP BY email