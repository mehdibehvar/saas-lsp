<?php

return [
    'name' => 'Support',
    'model_map' => [
        'personas' => [
            'model' => \App\Core\Persona\Entities\Persona::class,
            'route' => 'core.persona.edit',
            'property' => 'name',
        ],
        'lms_product_items' => [
            'model' => \App\Modules\LMS\Product\Entities\ProductItem::class,
            'route' => '',
            'property' => 'title',
        ],
    ],
    'default_community_users_count' => 5,
];
