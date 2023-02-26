<?php

return [
    'name' => 'Support',
    'model_map' => [
        'personas' => [
            'model' => \App\Core\Persona\Entities\Persona::class,
            'route' => 'core.persona.edit',
            'property' => 'name',
        ],
    ],
];
