<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Certification;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\CertificationWelcomeVerifier;
use App\Modules\LMS\Assessment\StepsHandler\DTOs\MyRouteDTO;
use App\Modules\LMS\Assessment\StepsHandler\StepsHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class UserCertificationController extends Controller
{
    public function intro(Request $request, $productSlug)
    {
        try {
            $assessmentDTO = new AssessmentDTO();
            $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

            if ($userAssessmentData->assessment()->productItemAssessmentSteps()->whereNotNull('published_at')->count() == 0
                or is_null($userAssessmentData->certificationItem()->published_at)
            ) {
                return WebResponse::redirectBack();
            }

            if ($userAssessmentData->assessment()->hasNotAnySteps()) {
                $assessmentStep = AssessmentStep::new($userAssessmentData->assessment(), 0, 'intro', CertificationAssessmentStepStatus::Result, 1);
                $assessmentStep->save();

                return WebResponse::appView('app.assessment.certification.intro', compact('userAssessmentData'));
            }

            if ($userAssessmentData->assessment()->passedIntro()) {
                return WebResponse::redirect($userAssessmentData->getCurrentUri());
            }

        } catch (\Exception $e) {
            return WebResponse::redirectBack();
        }

        return WebResponse::appView('app.assessment.certification.intro', compact('userAssessmentData'));

    }

    public function welcome(Request $request, $productSlug, $step)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

        if ($userAssessmentData->assessment()->passedCurrentStep($step)) {
//            FlashMessage::error('ابتدا باید مرحله فعلی را قبول شوید');
            return WebResponse::redirect($userAssessmentData->getCurrentUri());
        }

        try {
            if ($userAssessmentData->lastAssessmentStep()) {
                $certificationWelcomeVerifier = new CertificationWelcomeVerifier();
                $certificationWelcomeVerifier->verify($userAssessmentData->assessment(), $userAssessmentData->lastAssessmentStep());
            }
            $request = $this->addStepAndStatusToRequest($request, $step, $userAssessmentData);

            $data = (new StepsHandler())->welcome($request, $userAssessmentData);
        } catch (TestIsStartedException $exception) {
//            FlashMessage::error($exception->getMessage());
            return WebResponse::redirect(sprintf('/app/%s/assessment/%s/action', $userAssessmentData->product()->slug, $userAssessmentData->getCurrentStep()));
        } catch (\Exception $e) {
//            FlashMessage::error($e->getMessage());
            return WebResponse::redirect($userAssessmentData->getCurrentUri());
        }

        return WebResponse::view($data->getViewAddress(), compact('data'));
    }

    public function action(Request $request, $productSlug, $step)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

        if (!$userAssessmentData->assessment()->isCurrentStep($step)) {
//            FlashMessage::error('مرحله آزمون اشتباه است');
            return WebResponse::redirect($userAssessmentData->getCurrentUri());
        }

        if ($userAssessmentData->lastAssessmentStep()->suspend_to->gt(Carbon::now())) {
//            FlashMessage::error('هنوز زمان آزمون شما فرا نرسیده است.');
            return WebResponse::redirectBack();
        }

        try {
            $userAssessmentData->lastAssessmentStep()->changeStatusToAction();
            $userAssessmentData = $assessmentDTO->fromProduct($productSlug);
            $request = $this->addStepAndStatusToRequest($request, $step, $userAssessmentData);

            $certificationItem = $userAssessmentData->certificationItem();
            $data = (new StepsHandler())->getStepData($request, $userAssessmentData, $certificationItem);
        } catch (\Exception $e) {
//            FlashMessage::error($e->getMessage());
            return WebResponse::redirect($userAssessmentData->getCurrentUri());
        }
        return WebResponse::view($data->getViewAddress(), compact('data'));
    }

    public function save(Request $request, $productSlug, $step)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);
        if (!$userAssessmentData->assessment()->isCurrentStep($step)) {
//            FlashMessage::error('مرحله آزمون اشتباه است');
            return WebResponse::redirect($userAssessmentData->getCurrentUri());
        }

        try {
            $certificationItem = $userAssessmentData->certificationItem();
            $request = $this->addStepAndStatusToRequest($request, $step, $userAssessmentData);

            $stepsHandler = new StepsHandler();
            if ($stepsHandler->requiresAjaxCommunication($request, $userAssessmentData, $certificationItem)) {

                if ($request->request->has('finish')) {
                    return WebResponse::redirect(sprintf('/app/%s/assessment/%s/waiting', $userAssessmentData->product()->slug, $step));
                }

                if ($stepsHandler->answer($request, $userAssessmentData, $certificationItem)) {
                    return JsonResponse::success('پاسخ شما با موفقیت ذخیره شده');
                }
            }

            if ($stepsHandler->answer($request, $userAssessmentData, $certificationItem)) {
                return WebResponse::redirect(sprintf('/app/%s/assessment/%s/waiting', $userAssessmentData->product()->slug, $step));
            }

        } catch (\Exception $e) {
//            FlashMessage::error($e->getMessage());
            return WebResponse::redirect(sprintf('/app/%s/assessment/%s/waiting', $userAssessmentData->product()->slug, $step));
        }

        return WebResponse::redirect(sprintf('/app/%s/assessment/%s/waiting', $userAssessmentData->product()->slug, $step));
    }

    public function waiting(Request $request, $productSlug, $step)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

        if (!$userAssessmentData->assessment()->isCurrentStep($step)) {
//            FlashMessage::error('مرحله آزمون اشتباه است');
            return WebResponse::redirect($userAssessmentData->getCurrentUri());
        }

        if ($userAssessmentData->lastAssessmentStep()->isWaitTimeFinished()) {
            return WebResponse::redirect(sprintf('/app/%s/assessment/%s/result', $userAssessmentData->product()->slug, $step));
        }

        $userAssessmentData->lastAssessmentStep()->changeStatusToWaiting();
        $certificationItem = $userAssessmentData->certificationItem();
        $request = $this->addStepAndStatusToRequest($request, $step, $userAssessmentData);

        $data = (new StepsHandler())->getStepData($request, $userAssessmentData, $certificationItem);

        return WebResponse::view($data->getViewAddress(), compact('data'));
    }

    public function result(Request $request, $productSlug, $step)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);
        $userAssessmentData->lastAssessmentStep()->changeStatusToResult();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

        //TODO: Check if all steps passed then set assessment as passed

        if (is_null($userAssessmentData->lastAssessmentStep()->result_notified_at)) {
            //TODO: Notify user
        }

        $certificationItem = $userAssessmentData->certificationItem();
        $request = $this->addStepAndStatusToRequest($request, $step, $userAssessmentData);

        $data = (new StepsHandler())->getStepData($request, $userAssessmentData, $certificationItem);

        return WebResponse::view($data->getViewAddress(), compact('data'));
    }

    public function certification(Request $request, $productSlug)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

        if (!is_null($userAssessmentData->assessment()->finished_at)) {
            return WebResponse::view('app.assessment.certification.certification');
        }

        $allAssessmentStepItemsCount = $userAssessmentData->assessment()->productItemAssessmentSteps()->count();
        $allPassedAssessmentStepsCount = $userAssessmentData->assessment()->assessmentSteps()->where('passed', 1)->count();

        if ($allAssessmentStepItemsCount != $allPassedAssessmentStepsCount) {
//            FlashMessage::warning('آزمون شما هنوز به پایان نرسیده است');
            return WebResponse::redirect($userAssessmentData->getCurrentUri());
        }

        $userAssessmentData->assessment()->update([
            'finished_at' => Carbon::now(),
        ]);

        return WebResponse::view('app.assessment.certification.certification');
    }

    public function myRoute(Request $request, $productSlug)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

        $myRouteDTOs = [];

        $assessmentSteps = $userAssessmentData->assessmentSteps();
        foreach ($assessmentSteps as $assessmentStep) {
            $stepFinished = $assessmentStep->status == CertificationAssessmentStepStatus::Result->value;
            if ($assessmentStep->item_type == 'intro') {
                $myRouteDTOs[] = new MyRouteDTO(null, $assessmentStep->gift_ids_in_persian, $assessmentStep->step, $assessmentStep->step, $stepFinished);
                continue;
            }
            if (in_array($assessmentStep->item_type, ['quiz', 'kata', 'interview'])) {
                $answerSheet = $assessmentStep->answerSheet()->first();

                $myRouteDTOs[] = new MyRouteDTO($answerSheet, $assessmentStep->gift_ids_in_persian, $assessmentStep->step, $assessmentStep->step, $stepFinished);
            }
        }

        return WebResponse::view('app.assessment.certification.myroute', compact('userAssessmentData', 'myRouteDTOs'));
    }

    public function contestBoard(Request $request, $productSlug)
    {
        $assessmentDTO = new AssessmentDTO();
        $userAssessmentData = $assessmentDTO->fromProduct($productSlug);

        $competitors = Assessment::where('product_id', $userAssessmentData->product()->id)->orderBy('xp', 'DESC')->get();

        return WebResponse::view('app.assessment.certification.contest-board', compact('competitors'));
    }

    private function addStepAndStatusToRequest(Request $request, int $step, AssessmentDTO $userAssessmentData): Request
    {
        $request->request->add([
            'step' => $step,
            'status' => ucfirst(CertificationAssessmentStepStatus::from($userAssessmentData->lastAssessmentStep()->status)->name)
        ]);

        return $request;
    }
}
