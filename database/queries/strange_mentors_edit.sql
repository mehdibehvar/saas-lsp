DELETE FROM lms_faculty
WHERE lms_faculty.user_id = (
	SELECT id FROM `users` WHERE email='imaniimani.110@gmail.com'
);

SELECT id FROM `users` WHERE email='imaniimani.110@gmail.com' LIMIT 1;

SELECT *
FROM lms_products
WHERE json_contains(
    lms_products.mentors, 
    CONVERT(
        (SELECT id FROM `users` WHERE email='imaniimani.110@gmail.com' LIMIT 1),
        CHAR
    )
)
OR
JSON_OVERLAPS(
    lms_products.teachers,
    concat(
        '{"id":',
        CONVERT(
            (SELECT id FROM `users` WHERE email='imaniimani.110@gmail.com' LIMIT 1),
            CHAR
        ),
        "}"
    )
);

UPDATE lms_products
SET lms_products.mentors=
JSON_ARRAY_APPEND(
    lms_products.mentors,
    '$',
    (SELECT id FROM users WHERE users.email = 'imaniimani.110@gmail.com' LIMIT 1)
)
WHERE lms_products.title LIKE '%php%';