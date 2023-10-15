<?php


use App\Modules\HR\Shared\Enums\Positions;

return [
    'authors' => [
        Positions::Manager->value,
        Positions::SystemAdmin->value,
        Positions::ContentManager->value,
        Positions::ContentWriter->value,
        Positions::ContentEditor->value,
        Positions::SeoManager->value,
        Positions::SeoExpert->value,
        Positions::MarketingManager->value,
        Positions::Copywriter->value,
    ]
];
