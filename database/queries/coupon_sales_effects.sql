SELECT salesflow_coupons.label,
	salesflow_carts.status,
    COUNT(salesflow_cart_items.id) as items_cnt,
	SUM(salesflow_cart_items.final_price) AS items_price,
    COUNT(salesflow_carts.id) as carts_cnt,
    SUM(salesflow_carts.final_price) AS carts_price
FROM salesflow_coupons
INNER JOIN `salesflow_cart_items` ON 
	salesflow_coupons.id=salesflow_cart_items.coupon_id
INNER JOIN salesflow_carts ON
	salesflow_carts.id = salesflow_cart_items.cart_id
    OR
    salesflow_carts.coupon_id=salesflow_coupons.id
WHERE `label` IN ('oto80cap','thot80cap','tfe80cap','ofch80cap')
	AND (salesflow_carts.id IS NOT NULL OR salesflow_cart_items.id IS NOT NULL)
GROUP BY salesflow_coupons.label, salesflow_carts.status;