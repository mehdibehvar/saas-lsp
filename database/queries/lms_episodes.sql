SELECT lms_products.title AS 'نام دوره',
SEC_TO_TIME(
	CAST(JSON_EXTRACT(lms_products.meta, '$.attachment_duration_sum') AS UNSIGNED)
) AS 'مدت زمان دوره',
chapters.title AS 'سرفصل',
lms_product_items.title AS 'جلسه',
SEC_TO_TIME(
	CAST(JSON_EXTRACT(lms_product_items.payload, '$.attachment_duration_sum') AS UNSIGNED)
) AS 'مدت زمان جلسه',
CONCAT('https://up.7learn.com/z/s/', core_attachments.url) AS 'لینک ویدئو',
format_bytes(core_attachments.size) AS 'حجم ویدئو'

FROM `lms_products`
INNER JOIN lms_product_items ON
	lms_product_items.product_id=lms_products.id
    AND lms_product_items.published_at IS NOT NULL
    AND lms_product_items.deleted_at IS NULL
    AND lms_product_items.type = 2
INNER JOIN lms_product_items AS chapters ON
	chapters.product_id=lms_products.id
    AND chapters.id=lms_product_items.parent_id
    AND chapters.published_at IS NOT NULL
    AND chapters.deleted_at IS NULL
    AND chapters.type=1
INNER JOIN core_entity_has_attachment ON
	core_entity_has_attachment.entity_id=lms_product_items.id
    AND core_entity_has_attachment.entity_type='lms_product_items'
INNER JOIN core_attachments ON
	core_entity_has_attachment.attachment_id=core_attachments.id
    AND core_attachments.type='main_video'
WHERE lms_products.id IN (89, 86)
GROUP BY lms_product_items.id
ORDER BY lms_products.id, chapters.order, lms_product_items.order;