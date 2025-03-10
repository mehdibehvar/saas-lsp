UPDATE users
SET meta = JSON_SET(
                meta,
                '$.mobile_verified',
                TRUE
            )
WHERE 
	mobile IS NOT NULL AND (
            JSON_UNQUOTE(JSON_EXTRACT(meta, '$.mobile_verified')) IS NULL
           OR JSON_UNQUOTE(JSON_EXTRACT(meta, '$.mobile_verified')) = 'false'
        );