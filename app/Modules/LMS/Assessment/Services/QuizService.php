<?php

namespace App\Modules\LMS\Assessment\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Assessment\DTOs\AnswerObjectValue;
use App\Modules\LMS\Assessment\DTOs\QuestionDTO;
use App\Modules\LMS\Assessment\DTOs\QuizResultDTO;
use App\Modules\LMS\Assessment\Entities\Quiz\AnswerSheet;
use App\Modules\LMS\Assessment\Enums\QuizDifficultyLevel;
use App\Modules\LMS\Assessment\Exceptions\Business\QuizApplicationException;
use App\Modules\LMS\Assessment\Processors\QuizProcessor;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class QuizService
{
    public AnswerSheet $answerSheet;
    public $currentQuestion;
    public $quiz;
    public $user;
    public QuizProcessor $quizProcessor;
    public $questions;

    private Request $request;
    private QuizResultDTO $result;
    private Carbon $terminatedAt;
    private QuestionDTO $questionDTO;
    private QuizServiceValidator $quizServiceValidator;
    private int $firstAvailableQuestion;

    public function __construct(Request $request, int $productItemId, $questionId, int $userId)
    {
        $this->request = $request;
        $this->quiz = ProductItem::with('product')->find($productItemId);
        $this->user = User::find($userId);
        $this->questions = $this->quiz->quizQuestions()->get();
        $this->currentQuestion = $this->questions->find($questionId);
        $this->quizProcessor = new QuizProcessor();
        $this->quizServiceValidator = new QuizServiceValidator($this);

        $this->quizServiceValidator->checkIfCurrentQuestionDoesNotExist();
    }

    public static function createAnswerSheet($quiz, $questions, User $user): AnswerSheet
    {
        $quizProcessor = new QuizProcessor();
        $answerSheet = self::findAnswerSheet($questions, $quiz, $user);
        $quizProcessor->calculateQuizTime($quiz, $answerSheet, $questions, $user);
        return self::findAnswerSheet($questions, $quiz, $user);
    }

    public static function findAnswerSheet($questions, $quiz, $user)
    {
        if (in_array($quiz->type->get_value(), [
                ProductItemType::Assessment->value,
                ProductItemType::Contest->value,
            ]) or
            in_array($quiz->parent->type->get_value(), [
                ProductItemType::Assessment->value,
                ProductItemType::Contest->value,
            ])
        ) {
            return AnswerSheet::where('quiz_id', $quiz->id)
                ->where('user_id', $user->ID)
                ->first();
        }

        return AnswerSheet::where('quiz_id', $quiz->id)
            ->where('user_id', $user->ID)
            ->first();
    }

    public function answer(): bool
    {
        $this->answerSheet = self::findAnswerSheet($this->currentQuestion, $this->quiz, $this->user);
        $this->terminatedAt = $this->quizProcessor->calculateQuizTime(
            $this->quiz,
            $this->answerSheet,
            (in_array($this->quiz->type->value, [
                ProductItemType::Assessment->value,
                ProductItemType::Contest->value,
            ])) ? $this->currentQuestion : $this->questions,
            $this->user
        );
        $this->questionDTO = (new QuestionDTO())->fromQuizQuestionTerminatedAt($this->quiz, $this->currentQuestion, $this->questions, $this->terminatedAt);

        $this->quizServiceValidator->checkIfQuizIsScheduled();

        if ($this->quizServiceValidator->checkIfQuizIsTerminated()) {
            throw QuizApplicationException::quizTimeExpired();
        }

        if ($this->answerQuestion()) {
            if ($this->quizServiceValidator->checkIfTheLastQuestionAnswered()) {
                throw QuizApplicationException::quizIsFinished();
            }

            $this->answerSheet->finished_at = Carbon::now();
            $this->answerSheet->save();

            return true;
        }

        throw QuizApplicationException::quizIsFinished();
    }

    private function answerQuestion(): bool
    {
        try {
            if (!is_null($this->answerSheet)) {
                $options = (new AnswerObjectValue())->fromRequest($this->request);
                $this->answerSheet->answer(
                    $this->currentQuestion->id,
                    $options,
                    QuizDifficultyLevel::from(strtoupper($this->currentQuestion->difficulty_level))->mark()
                )->save();

                return true;
            }
        } catch (\Exception $e) {
            if ($e->getMessage() == 'answer is marked') {
                return false;
            }
        }

        return true;
    }

    public function getResult(): QuizResultDTO
    {
        $this->answerSheet = self::findAnswerSheet($this->currentQuestion, $this->quiz, $this->user);
        return (new QuizResultDTO())->fromQuizAnswerSheetQuestions($this->quiz, $this->answerSheet, $this->questions, new QuizProcessor());
    }
}
