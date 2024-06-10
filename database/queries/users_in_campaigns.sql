/* یوزر های کمپین اسفند فروردین و اردیبهشت که سبد خرید اضافه کردن و خرید و تکمیل نکردن */

SELECT users.email AS email,
            users.mobile AS mobile,
            (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS name
FROM `salesflow_carts`
LEFT JOIN salesflow_coupons ON
	salesflow_coupons.id=salesflow_carts.coupon_id
    AND DATE(salesflow_coupons.created_at) >= '2024-02-20'
    AND salesflow_coupons.owner_type='marketing_campaigns'
INNER JOIN salesflow_cart_items ON
	salesflow_cart_items.cart_id=salesflow_carts.id
LEFT JOIN salesflow_coupons AS SLC ON
	SLC.id = salesflow_cart_items.coupon_id
    AND DATE(SLC.created_at) >= '2024-02-20'
    AND SLC.owner_type='marketing_campaigns'
INNER JOIN users ON
	users.id=salesflow_carts.user_id
    AND NOT EXISTS (
            SELECT 1
            FROM core_brand_supervisors
            WHERE core_brand_supervisors.user_id=users.id
        )
        AND users.national_code IS NULL
        AND (users.email IS NOT NULL OR users.mobile IS NOT NULL)
        
WHERE salesflow_carts.status != 'paid'
GROUP BY users.id