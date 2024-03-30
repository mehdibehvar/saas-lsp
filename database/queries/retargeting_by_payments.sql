SELECT 
	(CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
	users.email,
    users.mobile,
	lms_products.title,
    DATE(salesflow_payments.created_at) AS 'تاریخی که رفته درگاه'
FROM `salesflow_payments`
INNER JOIN salesflow_carts ON
	salesflow_carts.id=salesflow_payments.cart_id
INNER JOIN salesflow_cart_items ON
	salesflow_cart_items.cart_id=salesflow_carts.id
    AND salesflow_cart_items.entity_type='lms_products'
    AND salesflow_cart_items.entity_id NOT IN (
    	SELECT lms_enrollments.entity_id
        FROM lms_enrollments
        WHERE lms_enrollments.user_id=salesflow_carts.user_id
    )
INNER JOIN lms_products ON
	lms_products.id=salesflow_cart_items.entity_id
INNER JOIN users ON
	users.id=salesflow_carts.user_id
WHERE salesflow_payments.status != 1
ORDER BY lms_products.price DESC, lms_products.id, salesflow_payments.created_at DESC;