SELECT
	NOW() AS today,
	marketing_campaigns.is_active AS campaign_is_active,
    marketing_campaigns.banner_display_state,
    marketing_campaigns.starts_at,
    (CASE WHEN DATE(marketing_campaigns.starts_at) <= DATE(NOW()) THEN 'started' ELSE 'not start yet' END) AS campaign_start_status,
    marketing_campaigns.ends_at,
    (CASE WHEN DATE(marketing_campaigns.ends_at) <= DATE(NOW()) THEN 'finished' ELSE 'not finish yet' END) AS campaign_end_status,
    salesflow_coupons.label,
    salesflow_coupons.available_count,
    (salesflow_coupons.capacity - salesflow_coupons.available_count) AS used_count,
    salesflow_coupons.expires_at,
    (CASE WHEN DATE(salesflow_coupons.expires_at) <= DATE(NOW()) THEN 'expired' ELSE 'not expire yet' END) AS code_expire_status
FROM `marketing_campaigns`
INNER JOIN salesflow_coupons ON
	salesflow_coupons.owner_type='marketing_campaigns'
    AND salesflow_coupons.owner_id=marketing_campaigns.id
    AND salesflow_coupons.deleted_at IS NULL
LEFT JOIN salesflow_coupon_entities ON
    salesflow_coupons.id=salesflow_coupon_entities.coupon_id
WHERE slug LIKE 'nowruz404';