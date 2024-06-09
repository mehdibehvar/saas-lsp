/* لیست کلیه یوزر های هوک ها که دوره ی متخصص ندارن یک سال گذشته ( دسته بندی شده بابت هر هوک لیستی جدا) */
SELECT 
		cms_hook_downloads.hook_id,
        cms_hooks.title_fa,
		users.id AS user_id,
        users.email,
        users.mobile,
        (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name

FROM `users`

INNER JOIN cms_hook_downloads ON
	cms_hook_downloads.user_id=users.id
    OR
    cms_hook_downloads.email=users.email
    OR
    cms_hook_downloads.mobile=users.mobile

INNER JOIN cms_hooks ON
	cms_hooks.id = cms_hook_downloads.hook_id
    
LEFT JOIN lms_enrollments ON
	lms_enrollments.user_id=users.id
    AND lms_enrollments.entity_type='lms_products'
    AND lms_enrollments.entity_id != 21
    AND lms_enrollments.entity_id NOT IN (
    	SELECT id
        FROM lms_products
        WHERE lms_products.type=20
    )
    
WHERE 
	(
        cms_hook_downloads.created_at >= (NOW() - INTERVAL 1 YEAR)
    )
    AND lms_enrollments.id IS NULL