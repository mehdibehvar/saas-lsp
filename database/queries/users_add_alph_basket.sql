/* لیست همه کاربرانی که فقط دوره الفبا را در سبد خرید قرار دادن */
/* من اون کلمه فقط رو به این ترجمه کردم که یعنی هیچ دوره دیگه ای هم نخریده */

SELECT 
    users.id AS user_id,
    users.email,
    users.mobile,
    (CASE WHEN users.display_name IS NOT NULL THEN users.display_name ELSE users.real_name END) AS name,
    COUNT(DISTINCT(salesflow_cart_items.id)) AS cnt
FROM salesflow_carts
INNER JOIN users ON
	salesflow_carts.user_id=users.id
INNER JOIN salesflow_cart_items ON
	salesflow_cart_items.cart_id=salesflow_carts.id
INNER JOIN lms_products ON
	lms_products.id=salesflow_cart_items.entity_id
    AND salesflow_cart_items.entity_type='lms_products'
LEFT JOIN lms_enrollments AS SECen ON
	SECen.user_id=users.id
    AND SECen.entity_type='lms_products'
WHERE lms_products.id = 21 AND SECen.id IS NULL
GROUP BY salesflow_carts.user_id
