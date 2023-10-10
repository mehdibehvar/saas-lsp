<?php

use App\Modules\HR\Shared\Enums\Positions;

return [
    'name' => 'HR',
    'allowed_positions_for_from_support' => [
        Positions::Teacher->value,
    ]
];
