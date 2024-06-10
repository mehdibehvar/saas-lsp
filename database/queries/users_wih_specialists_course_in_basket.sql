SELECT 
    users.id AS user_id,
    users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    COUNT(DISTINCT(salesflow_cart_items.id)) AS cnt,
    (
    	SELECT 
            GROUP_CONCAT(
                'product_id: ',
                lms_products.id,
                ' - product_title: ',
                lms_products.title,
                ' - current_price: '
                
                SEPARATOR ',\n \n '
            )
        FROM `lms_products` AS lms_products
        WHERE lms_products.id=salesflow_cart_items.entity_id
    ) AS items
FROM salesflow_carts
INNER JOIN users ON
	salesflow_carts.user_id=users.id
INNER JOIN salesflow_cart_items ON
	salesflow_cart_items.cart_id=salesflow_carts.id
INNER JOIN lms_products ON
	lms_products.id=salesflow_cart_items.entity_id
    AND salesflow_cart_items.entity_type='lms_products'
WHERE lms_products.price >= 1100000
GROUP BY salesflow_carts.user_id
ORDER BY `cnt` DESC