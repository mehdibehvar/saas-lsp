SELECT DATE(verifyed_at),
COUNT(id) AS total_count,
SUM(amount) AS total_amount
FROM `salesflow_payments`
WHERE DATE(salesflow_payments.verifyed_at) = '2023-12-22'
GROUP BY DATE(salesflow_payments.verifyed_at);