<?php

return [
    'name' => 'Support',
    'model_map' => [
        'personas' => [
            'model' => \Core\Persona\Entities\Persona::class,
            'route' => 'core.persona.edit',
            'property' => 'name',
        ],
    ],
];
