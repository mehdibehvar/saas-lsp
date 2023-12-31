SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));

SELECT DATE(accounting_documents.created_at),
    sum(CASE WHEN accounting_records.account_id like '6%' THEN accounting_records.creditor_amount else 0 end) as total_income,
    sum(CASE WHEN accounting_records.account_id like '4%' THEN accounting_records.creditor_amount else 0 end) as total_cost,
    SUM(
        (CASE WHEN accounting_records.account_id like '6%' THEN accounting_records.creditor_amount else 0 end)
        +
        (CASE WHEN accounting_records.account_id like '4%' THEN accounting_records.creditor_amount else 0 end)
    ) AS total_amount,
    sum(CASE WHEN accounting_records.account_id = 61 THEN accounting_records.creditor_amount else 0 end) as all_lms_sell,
    sum(CASE WHEN accounting_records.account_id = 30 THEN accounting_records.creditor_amount else 0 end) as all_teachers_share,
    sum(CASE WHEN accounting_records.account_id = 42 THEN accounting_records.creditor_amount else 0 end) as all_tax_amount,
    sum(CASE WHEN accounting_records.entity_type = 'salesflow_payment_gateways' THEN accounting_records.debtor_amount else 0 end) as all_bank_pay,
    SUM(
        (CASE WHEN accounting_records.account_id like '6%' THEN accounting_records.creditor_amount else 0 end)
        +
        (CASE WHEN accounting_records.account_id like '4%' THEN accounting_records.creditor_amount else 0 end)
        -
        (CASE WHEN accounting_records.account_id = 30 THEN accounting_records.creditor_amount else 0 end)
        -
        (CASE WHEN accounting_records.account_id = 42 THEN accounting_records.creditor_amount else 0 end)
    ) AS l7earn_share,
    SUM(
        (CASE WHEN accounting_records.account_id = 61 THEN accounting_records.creditor_amount else 0 end)
        -
        (CASE WHEN accounting_records.account_id = 30 THEN accounting_records.creditor_amount else 0 end)
    ) AS l7_share
    
FROM `accounting_documents` 
INNER JOIN `accounting_records` ON accounting_documents.id = accounting_records.document_id
INNER JOIN lms_products ON lms_products.id=accounting_documents.entity_id
WHERE accounting_documents.entity_type='lms_products'
    AND accounting_documents.type='sale'
    AND accounting_documents.paid_at IS NOT NULL
    AND accounting_documents.deleted_at IS NULL
    AND DATE(accounting_documents.created_at) = '2023-12-22'
GROUP BY DATE(accounting_documents.created_at);