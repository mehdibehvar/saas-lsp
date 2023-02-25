<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Quiz;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Assessment\Entities\Quiz\AnswerSheet;
use App\Modules\LMS\Assessment\Entities\Quiz\Question;
use App\Modules\LMS\Assessment\Enums\QuizDifficultyLevel;
use App\Modules\LMS\Assessment\Processors\QuizProcessor;
use App\Modules\LMS\Assessment\Services\QuizService;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PanelQuestionController extends Controller
{
    public function index(Request $request)
    {

    }

    public function storeQuestion(Request $request, $itemId)
    {
        /** @var $quiz ProductItem * */
        $quiz = ProductItem::query()->findOrFail($itemId);

        $question = Question::new(
            $quiz,
            $request->get('question'),
            $request->get('options') ?? [],
            $request->get('correct_answer_description'),
            QuizDifficultyLevel::from($request->get('difficulty_level'))
        );
        $question->save();

        return WebResponse::redirectBack();
    }

    public function storeQuestionOptions(Request $request, $itemId)
    {
        $quiz = Question::find($request->get('quiz_id'));
        $quizOptions = $quiz->options;
        $nextOptionNumber = count($quizOptions) + 1;
        $quiz->options = [
            $nextOptionNumber => [
                'text' => $request->get('text'),
                'is_correct' => $request->get('is_correct'),
            ],
        ];

        $quiz->save();

        return WebResponse::redirectBack();
    }

    public function form(Request $request, $itemId)
    {
        $productItem = ProductItem::with('product')->find($itemId);
        if (!$productItem) {
            throw ProductItemApplicationException::couldNotFindProductItem();
        }
        $questions = $productItem->quizQuestions()->get();
        return WebResponse::view('app.assessment.quiz.question-manager', compact('productItem', 'questions'));
    }

    public function welcome(Request $request, $itemId)
    {
        $quiz = ProductItem::with('product')->find($itemId);
        if (!$quiz) {
//            FlashMessage::error('آزمون وجود ندارد');
            return WebResponse::redirectBack();
        }

        $questions = $quiz->quizQuestions;
        $answerSheet = AnswerSheet::where('quiz_id', $quiz->id)->first();

        $quizTitle = $quiz->title;
        $firstQuestionId = $questions->first()->id;
        $quizId = $quiz->id;
        if (Carbon::parse($quiz->scheduled_for) > Carbon::now()) {
            $nextSession = $quiz->next();
            return WebResponse::view('app.assessment.quiz.welcome', compact('quizTitle', 'firstQuestionId', 'quizId', 'nextSession'));
        }

        if ((!is_null($answerSheet) and QuizProcessor::checkIfQuizIsTerminated($answerSheet))
            or (!is_null($answerSheet) and $answerSheet->isAllQuestionsAnswered())) {
            $result = QuizProcessor::prepareQuizResult($quiz, $answerSheet, $questions);
            return WebResponse::view("app.assessment.quiz.result", compact('result'));
        }
        $nextSession = $quiz->next();
        return WebResponse::view('app.assessment.quiz.welcome', compact('quizTitle', 'firstQuestionId', 'quizId', 'nextSession'));
    }

    public function screen(Request $request, $item_id, $qid)
    {
        try {
            $quizService = new QuizService($request, $item_id, $qid, UserService::userId());
            if ($quizService->answer()) {
                return WebResponse::redirect("/app/quiz/{$item_id}/question/{$quizService->getFirstAvailableQuestion()}");
            }
        } catch (QuizIsScheduledException $exception) {
            $quizTitle = $quizService->getQuiz()->title;
            $quizId = $quizService->getQuiz()->id;
            $firstQuestionId = $quizService->getQuestions()->first()->id;

            return WebResponse::view('app.assessment.quiz.welcome', compact('quizTitle', 'firstQuestionId', 'quizId'));
        } catch (QuizIsFinishedException $e) {
            $result = $quizService->getResult();
            return WebResponse::view("app.assessment.quiz.result", compact('result'));
        } catch (QuizTimeExpiredException $e) {
            $result = $quizService->getResult();
            return WebResponse::view("app.assessment.quiz.result", compact('result'));
        }

        $questionDTO = $quizService->getQuestionDTO();
        $terminatedAt = $quizService->getTerminatedAt();

        return WebResponse::view("app.assessment.quiz.screen", compact('questionDTO', 'terminatedAt'));
    }

    public function result(Request $request, $itemId)
    {
        $user = UserService::user();

        $quiz = ProductItem::with('product')->find($itemId);
        if (!$quiz) {
            throw ProductItemApplicationException::couldNotFindProductItem();
        }

        $questions = $quiz->quizQuestions;

        $answerSheet = AnswerSheet::where('quiz_id', $quiz->id)->first();

        $result = QuizProcessor::prepareQuizResult($quiz, $answerSheet, $questions);

        return WebResponse::view("app.assessment.quiz.result", compact('result'));
    }
}
