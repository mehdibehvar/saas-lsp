SELECT
	'پرداخت آنلاین' AS pay_type,
	SUM(salesflow_payments.amount) AS total
FROM salesflow_payments
WHERE salesflow_payments.status=1
	AND DATE(salesflow_payments.verified_at) BETWEEN '2024-03-20' AND '2024-04-17'
UNION ALL
SELECT 
	'ثبت دستی' AS pay_type,
	SUM(lms_enrollments.pay_amount) AS total
FROM lms_enrollments
WHERE DATE(lms_enrollments.created_at) BETWEEN '2024-03-20' AND '2024-04-17'
	AND lms_enrollments.description LIKE '%ثبت نام توسط%'
    AND lms_enrollments.entity_id NOT IN (
    	SELECT salesflow_cart_items.entity_id
        FROM salesflow_cart_items
        INNER JOIN salesflow_carts ON
        	salesflow_carts.id=salesflow_cart_items.cart_id
        	AND salesflow_carts.user_id=lms_enrollments.user_id
        INNER JOIN salesflow_payments ON
        	salesflow_payments.cart_id=salesflow_carts.id
        	AND salesflow_payments.verified_at IS NOT NULL
        WHERE salesflow_cart_items.entity_type='lms_products'
    )