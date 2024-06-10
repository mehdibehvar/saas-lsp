SELECT 
	(CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
	users.email,
    users.mobile,
	salesflow_carts.total_price,
    DATE(salesflow_carts.updated_at) AS 'آخرین تاریخی که سبد آپدیت شده',
    (
    	SELECT 
            GROUP_CONCAT(
                'product_id: ',
                secondqr_product.id,
                ' - product_title: ',
                secondqr_product.title,
                ' - current_price: ',
                secondqr_product.price
                
                SEPARATOR ',\n \n '
            )
        FROM `salesflow_cart_items` AS other_items
        INNER JOIN lms_products AS secondqr_product ON
        	other_items.entity_type = 'lms_products'	
            AND secondqr_product.id=other_items.entity_id
        	AND other_items.entity_id NOT IN (
                SELECT lms_enrollments.entity_id
                FROM lms_enrollments
                WHERE lms_enrollments.user_id=salesflow_carts.user_id
            )
        WHERE other_items.cart_id=salesflow_carts.id
    ) AS 'آیتم های کارت که هنوز نخریده است'
FROM salesflow_carts
INNER JOIN salesflow_cart_items ON
	salesflow_cart_items.cart_id=salesflow_carts.id
    AND salesflow_cart_items.entity_type='lms_products'
    AND salesflow_cart_items.entity_id NOT IN (
    	SELECT lms_enrollments.entity_id
        FROM lms_enrollments
        WHERE lms_enrollments.user_id=salesflow_carts.user_id
    )
INNER JOIN users ON
	users.id=salesflow_carts.user_id
WHERE salesflow_carts.status != 'paid'
	AND DATE(salesflow_carts.created_at) >= '2024-04-20'
    AND salesflow_carts.total_price >= 2000000
ORDER BY salesflow_carts.total_price DESC, salesflow_carts.updated_at DESC