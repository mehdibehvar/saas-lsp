SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));

SELECT 
lms_products.id,
lms_products.title,
users.id,
(CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS teacher_name,
    SUM(accounting_records.creditor_amount) AS teacher_share
    
FROM `accounting_documents` 
INNER JOIN `accounting_records`
	ON accounting_documents.id = accounting_records.document_id
    AND accounting_records.entity_type='users'
    AND accounting_records.account_id=30
INNER JOIN lms_products ON lms_products.id=accounting_documents.entity_id
INNER JOIN users ON users.id = accounting_records.entity_id
WHERE accounting_documents.entity_type='lms_products'
    AND accounting_documents.type='sale'
    AND accounting_documents.paid_at IS NOT NULL
    AND accounting_documents.deleted_at IS NULL
GROUP BY accounting_documents.entity_id, accounting_records.entity_id