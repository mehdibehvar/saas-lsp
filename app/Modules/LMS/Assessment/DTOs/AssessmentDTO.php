<?php

namespace App\Modules\LMS\Assessment\DTOs;

use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentType;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Enrollment\Exceptions\Business\SubscriptionApplicationException;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;

class AssessmentDTO
{
    private $assessment;
    private $assessmentSteps;
    private $user;
    private $product;

    public function fromProduct(string $productSlug): AssessmentDTO
    {
        $product = Product::whereSlug($productSlug)->first();
        $user = UserService::user();
        $userProductEnrollment = Subscription::findByUserAndProduct($user->id, $product->id);
        if (!$userProductEnrollment) {
            throw SubscriptionApplicationException::userDoesNotHaveAccessToProduct();
        }

        $userAssessment = Assessment::findByUserAndProductAndEnrollment($user->id, $product->id, $userProductEnrollment->id);
        if (!$userAssessment) {
            //TODO: Concentrate on different type of assessment (Expert, Mini, ...)
            $assessment = Assessment::new(
                $product->id,
                $userProductEnrollment->id,
                $user->ID
            );
            $assessment->type = CertificationAssessmentType::Expert->value;
            $assessment->save();

            $userAssessment = Assessment::findByUserAndProductAndEnrollment($user->id, $product->id, $userProductEnrollment->id);
        }

        $assessmentDTO = new self();
        $assessmentDTO->assessment = $userAssessment;
        $assessmentDTO->assessmentSteps = $userAssessment->assessmentSteps;
        $assessmentDTO->user = $user;
        $assessmentDTO->product = $product;

        return $assessmentDTO;
    }

    public function assessment(): Assessment
    {
        return $this->assessment;
    }

    public function assessmentSteps()
    {
        return $this->assessmentSteps;
    }

    public function user(): User
    {
        return $this->user;
    }

    public function lastAssessmentStep(): ?AssessmentStep
    {
        return $this->assessmentSteps->last();
    }

    public function product(): Product
    {
        return $this->product;
    }

    public function getNextStep(): int
    {
        $allAssessmentSteps = $this->assessment->productItemAssessmentSteps()->whereNotNull('published_at')->get();
        if (isset($allAssessmentSteps[$this->assessment->step + 1])) {
            return array_search($allAssessmentSteps[$this->assessment->step + 1]->toArray(), $allAssessmentSteps->toArray());
        }

        return 0;
    }

    public function getCurrentStep(): int
    {
        return $this->assessment->step;
    }

    public function getCurrentStatus(): string
    {
        if (!$this->lastAssessmentStep()) {
            return '';
        }
        return strtolower(CertificationAssessmentStepStatus::from($this->lastAssessmentStep()->status)->name);
    }

    public function getCurrentUri(): string
    {
        if (!$this->getCurrentStatus() or empty($this->getCurrentStatus())) {
            return sprintf('/app/%s/assessment/intro', $this->product()->slug);
        }

        $allAssessmentStepItemsCount = $this->assessment()->productItemAssessmentSteps()->count();
        $allPassedAssessmentStepsCount = $this->assessment()->assessmentSteps()->where('passed', 1)->count();
        if ($allAssessmentStepItemsCount == $allPassedAssessmentStepsCount and !is_null($this->assessment()->finished_at)) {
            return sprintf('/app/%s/assessment/certification', $this->product()->slug);
        }

        return sprintf('/app/%s/assessment/%s/%s', $this->product()->slug, $this->getCurrentStep(), $this->getCurrentStatus());
    }

    public function certificationItem(): ProductItem
    {
        return $this->product()->items()->certification()->first();
    }
}
