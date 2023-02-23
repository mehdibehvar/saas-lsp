<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Traits;

trait Giftable
{
    public function presentGifts(): bool
    {
        $lastAssessmentStep = $this->userAssessmentDTO->lastAssessmentStep();

        if (array_keys($lastAssessmentStep->gifts->toArray()) == array_keys(json_decode($lastAssessmentStep->gift_ids ?? '', true) ?? [])) {
            return true;
        }

        $gifts = $lastAssessmentStep->gifts;

        $givenGiftsIDs = $gifts->assignTo($this->userAssessmentDTO->user());

        $lastAssessmentStep->setGivenGifts($givenGiftsIDs);

        $lastAssessmentStep->save();

        return true;
    }
}
