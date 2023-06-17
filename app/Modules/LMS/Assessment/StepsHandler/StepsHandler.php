<?php

namespace App\Modules\LMS\Assessment\StepsHandler;


use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsInterface;
use Illuminate\Http\Request;

class StepsHandler
{
    public function welcome(Request $request, AssessmentDTO $assessmentDTO, $certificationItem = null)
    {
        return $this->getRelatedStepProcessor($request, $assessmentDTO, $certificationItem)->getStatusWelcomeData();
    }

    public function answer(Request $request, AssessmentDTO $assessmentDTO, $certificationItem)
    {
        return $this->getRelatedStepProcessor($request, $assessmentDTO, $certificationItem)->answer();
    }

    public function requiresAjaxCommunication(Request $request, AssessmentDTO $assessmentDTO, $certificationItem = null): bool
    {
        return $this->getRelatedStepProcessor($request, $assessmentDTO, $certificationItem)->requiresAjaxCommunication();
    }

    public function getStepData(Request $request, AssessmentDTO $assessmentDTO, $certificationItem)
    {
        return $this->getRelatedStepProcessor($request, $assessmentDTO, $certificationItem)->{sprintf("getStatus%sData", $request->request->get('status'))}();
    }

    private function getRelatedStepProcessor(Request $request, AssessmentDTO $assessmentDTO, $certificationItem = null): StepsInterface
    {
        $productItemAssessmentSteps = $assessmentDTO->assessment()->productItemAssessmentSteps()->whereNotNull('published_at')->get();
        $className = ucfirst(strtolower($productItemAssessmentSteps[$request->request->get('step')]->type->key()));
        $currentStep = new \ReflectionClass("\App\Modules\LMS\Assessment\StepsHandler\Processors\\" . $className . "StepsProcessor");
        return $currentStep->newInstanceArgs([$request, $assessmentDTO, $certificationItem]);
    }
}
