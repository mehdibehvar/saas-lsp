<?php

namespace App\Modules\LMS\Assessment\DTOs;

use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class AssessmentViewDTO
{

    public static function getStickyNavData(int $step, AssessmentDTO $userAssessmentDTO, ProductItem $productItem): array
    {
        return [
            'item_css' => self::getCssItem($userAssessmentDTO->getCurrentStep(), $step),
            'icon' => self::getItemBasedOnProductItemType($productItem),
        ];
    }

    private static function getCssItem(int $assessmentStep, int $currentStep): string
    {
        $cssItem = '';
        if ($currentStep == $assessmentStep) {
            $cssItem = 'active';
        } else if ($currentStep < $assessmentStep) {
            $cssItem = 'passed';
        }

        return $cssItem;
    }

    private static function getItemBasedOnProductItemType(ProductItem $productItem): string
    {
        return match ($productItem->type) {
            ProductItemType::Intro => 'icon-smart_display',
            ProductItemType::Quiz => 'icon-assignment_turned',
            ProductItemType::Kata => 'icon-assignment',
            ProductItemType::Interview => 'icon-contact_phone',
        };
    }
}
