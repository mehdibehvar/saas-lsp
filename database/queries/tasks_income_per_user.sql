SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));

SELECT
   users.email,
   users.real_name,
   SUM(
    CASE
        WHEN
            payment_id IS NULL AND paid_at IS NOT NULL
        THEN
            income 
        ELSE
            CASE WHEN
                payment_id IS NOT NULL
            THEN
                salesflow_payments.amount 
            ELSE 0 END
    END
    ) AS total_income,
    COUNT(DISTINCT(bpms_tasks.id)) AS total_tasks,
    SUM(
    CASE
        WHEN
            payment_id IS NOT NULL OR paid_at IS NOT NULL
        THEN
            1
        ELSE
            0
    END
    ) AS success_count,
    SUM(
    CASE
        WHEN
            payment_id IS NOT NULL OR paid_at IS NOT NULL
        THEN
            1
        ELSE
            0
    END
    )*100/COUNT(DISTINCT(bpms_tasks.id)) AS CR,
    DATE(MIN( 
    CASE
        WHEN
            payment_id IS NULL 
        THEN
            paid_at 
        ELSE
            salesflow_payments.verified_at 
    END
    )) AS from_date,
    DATE(MAX( 
    CASE
        WHEN
            payment_id IS NULL 
        THEN
            paid_at 
        ELSE
            salesflow_payments.verified_at 
    END
    )) AS to_date,
    DATE_FORMAT(
        (CASE
            WHEN
                payment_id IS NULL 
            THEN
                paid_at 
            ELSE
                salesflow_payments.verified_at 
        END)
        ,"%Y-%m(%M)"
    ) AS month,
    SUM(
        CASE WHEN (CASE
            WHEN
                payment_id IS NULL 
            THEN
                paid_at 
            ELSE
                salesflow_payments.verified_at 
            END) < bpms_tasks.created_at
        THEN 1
        ELSE 0 END
    ) AS fraud_count,
    ( SUM(
        CASE WHEN (CASE
            WHEN
                payment_id IS NULL 
            THEN
                paid_at 
            ELSE
                salesflow_payments.verified_at 
            END) < bpms_tasks.created_at
        THEN 1
        ELSE 0 END
    )*100/SUM(
    CASE
        WHEN
            payment_id IS NOT NULL OR paid_at IS NOT NULL
        THEN
            1
        ELSE
            0
    END
    )) AS fraud_rate
FROM
   `bpms_tasks` 
   INNER JOIN
      users 
      ON users.id = bpms_tasks.owner_id 
   LEFT JOIN
      salesflow_payments 
      ON salesflow_payments.id = bpms_tasks.payment_id 
WHERE
   bpms_tasks.deleted_at IS NULL
GROUP BY
   bpms_tasks.owner_id,
    DATE_FORMAT(
        (CASE
            WHEN
                payment_id IS NULL 
            THEN
                paid_at 
            ELSE
                salesflow_payments.verified_at 
        END)
        ,"%Y-%m(%M)"
    ) 
ORDER BY
   `month` DESC,
   `CR` DESC,
   `total_income` DESC;