<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Processors;

use App\Core\User\Facades\UserService;
use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\DTOs\QuizDTO;
use App\Modules\LMS\Assessment\Entities\Quiz\AnswerSheet;
use App\Modules\LMS\Assessment\Entities\Quiz\Question;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Enums\QuizAnswerSheetStatus;
use App\Modules\LMS\Assessment\Services\QuizService;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasActionInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasAnswerInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasResultInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasWaitingInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsDTOInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsInterface;
use App\Modules\LMS\Assessment\StepsHandler\DTOs\QuizStepDTO;
use App\Modules\LMS\Assessment\StepsHandler\Exceptions\StepIsInactiveException;
use App\Modules\LMS\Assessment\StepsHandler\Traits\Giftable;
use App\Modules\LMS\Assessment\StepsHandler\Traits\WelcomeTrait;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class QuizStepsProcessor implements StepsInterface, HasActionInterface, HasWaitingInterface, HasResultInterface, HasAnswerInterface
{
    use WelcomeTrait;
    use Giftable;

    private Request $request;
    private AssessmentDTO $userAssessmentDTO;
    private $currentStep;
    private $currentStepStatus;
    private $certificationItem;

    public function __construct(Request $request, AssessmentDTO $userAssessmentDTO, $certificationItem = null)
    {
        $this->request = $request;
        $this->currentStep = $request->request->get('step');
        $this->currentStepStatus = $request->request->get('status');
        $this->userAssessmentDTO = $userAssessmentDTO;
        $this->certificationItem = $certificationItem;
    }

    public function getStatusWelcomeData(): StepsDTOInterface
    {
        if ($this->isStepInactive()) {
            throw StepIsInactiveException::causeStepIsNotActive();
        }

        $this->userAssessmentDTO = $this->welcome($this->userAssessmentDTO);

        $quizStepDto = new QuizStepDTO();
        $quizStepDto->setUserAssessmentDTO($this->userAssessmentDTO);
        $quizStepDto->setViewAddress('app.assessment.certification.welcome');
        $quizStepDto->setTitle(sprintf('مرحله %s: %s', $this->currentStep, $this->userAssessmentDTO->assessment()->productItemAssessmentSteps()->get()[$this->currentStep]->title));
        $quizStepDto->setStepInPersian(sprintf('مرحله %s', $this->currentStep));
        return $quizStepDto;
    }

    public function getStatusActionData(): StepsDTOInterface
    {
        $data = $this->getQuizProductItemAndQuestions();

        $answerSheet = QuizService::findAnswerSheet($data['questions'], $data['currentQuizProductItem'], UserService::user());
        if ($answerSheet) {
            $quizQuestions = $this->convertQuestionsToQuizDTO($data['questions']);
            return $this->setQuizStepDTO($answerSheet, $quizQuestions, $data['questions']);
        }

        $answerSheet = QuizService::createAnswerSheet(
            $data['currentQuizProductItem'],
            $data['questions'],
            UserService::user()
        );

        $quizQuestions = $this->convertQuestionsToQuizDTO($data['questions']);

        $this->userAssessmentDTO->lastAssessmentStep()->update([
            'item_id' => $data['currentQuizProductItem']->id,
            'item_type' => 'quiz',
            'answer_sheet_id' => $answerSheet->id,
        ]);

        return $this->setQuizStepDTO($answerSheet, $quizQuestions, $data['questions']);
    }

    public function getStatusWaitingData(): StepsDTOInterface
    {
        $data = $this->getQuizProductItemAndQuestions();
        /**@var AnswerSheet $answerSheet */
        $answerSheet = QuizService::findAnswerSheet($data['questions'], $data['currentQuizProductItem'], UserService::user());
        if ($answerSheet->status == QuizAnswerSheetStatus::Pending and is_null($answerSheet->answers)) {
            $answerSheet->status = QuizAnswerSheetStatus::Failed;
            $answerSheet->save();
        }

        if (is_null($this->userAssessmentDTO->lastAssessmentStep()->result_showed_at)) {
            $this->userAssessmentDTO->lastAssessmentStep()->result_showed_at = Carbon::now()->addMinutes(30);
            $this->userAssessmentDTO->lastAssessmentStep()->save();
        }
        $step1DTO = new QuizStepDTO();
        $step1DTO->setViewAddress('app.assessment.certification.waiting');
        $step1DTO->setUserAssessmentDTO($this->userAssessmentDTO);
        return $step1DTO;
    }

    public function getStatusResultData(): StepsDTOInterface
    {
        $quizService = new QuizService(
            $this->request,
            $this->userAssessmentDTO->lastAssessmentStep()->item_id,
            $this->userAssessmentDTO->lastAssessmentStep()->item->quizQuestions()->pluck('id')->toArray(),
            UserService::userId()
        );

        $this->userAssessmentDTO->lastAssessmentStep()->update([
            'xp' => $quizService->getResult()->getEarnedXPs(),
        ]);

        $this->userAssessmentDTO->assessment()->update([
            'xp' => $this->userAssessmentDTO->assessment()->assessmentSteps()->sum('xp'),
        ]);

        $stepDTO = new QuizStepDTO();
        $stepDTO->setResultDTO($quizService->getResult());
        $stepDTO->setUserAssessmentDTO($this->userAssessmentDTO);
        $stepDTO->setViewAddress('app.assessment.certification.result');

        if ($stepDTO->getResultDTO()->isSuccessful()) {
            $this->presentGifts();
        }

        return $stepDTO;
    }

    public function answer(): bool
    {
        $questionId = $this->request->request->get('questionId');
        $itemId = $this->request->request->get('itemId');
        $this->request->request->remove('questionId');
        $this->request->request->remove('itemId');

        $quizService = new QuizService(
            $this->request,
            $itemId,
            $questionId,
            UserService::userId()
        );

        if ($quizService->answer()) {
            $answerSheet = $this->userAssessmentDTO->lastAssessmentStep()->answerSheet;
            if ($this->userAssessmentDTO->product()->type == ProductType::Contest) {
                $this->userAssessmentDTO->lastAssessmentStep()->update([
                    'passed' => $answerSheet->status->get_value() == 'PASSED' ? 1 : 0,
                    'result_showed_at' => Carbon::now()->subMinute(),
                ]);
                $this->userAssessmentDTO->lastAssessmentStep()->changeStatusToWaiting();;
            } else {
                $this->userAssessmentDTO->lastAssessmentStep()->update([
                    'passed' => $answerSheet->status->get_value() == 'PASSED' ? 1 : 0,
                    'result_showed_at' => Carbon::now()->addMinutes(30),
                ]);
            }
            return true;
        }
        return false;
    }

    public function requiresAjaxCommunication(): bool
    {
        return true;
    }

    private function isStepInactive(): bool
    {
        $publishedAt = $this->userAssessmentDTO->assessment()->productItemAssessmentSteps()->get()[$this->userAssessmentDTO->getNextStep()]->published_at;

        return is_null($publishedAt);
    }

    private function convertQuestionsToQuizDTO($questions): array
    {
        $quizQuestions = [];
        foreach ($questions as $question) {
            $quizQuestions[] = new QuizDTO($question);
        }

        return $quizQuestions;
    }

    private function getQuizProductItemAndQuestions(): array
    {
        $assessmentStepQuizzes = $this->userAssessmentDTO->assessmentSteps()
            ->where('item_type', 'quiz')
            ->where('status', CertificationAssessmentStepStatus::Result->value);

        $currentQuizProductItem = ProductItem::where('parent_id', $this->certificationItem->id)->where('type', ProductItemType::Quiz)->orderBy('order')->get()[$assessmentStepQuizzes->count()];
        /**@var Question $currentQuestions */
        $questions = $this->certificationItem->quizQuestions()->where('product_item_id', $currentQuizProductItem->id)->get();

        return [
            'currentQuizProductItem' => $currentQuizProductItem,
            'questions' => $questions,
        ];
    }

    private function setQuizStepDTO($answerSheet, $quizQuestions, $questions): QuizStepDTO
    {
        $quizStep = new QuizStepDTO();
        $quizStep->setViewAddress('app.assessment.certification.quiz');
        $quizStep->setAnswerSheet($answerSheet);
        $quizStep->setQuizDTO($quizQuestions);
        $quizStep->setUserAssessmentDTO($this->userAssessmentDTO);
        $quizStep->setTitle(" مرحله دوم: آزمون تستی سطح " . $questions->first()->difficulty_level->toPersian());

        return $quizStep;
    }
}
