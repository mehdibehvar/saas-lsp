<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Quiz;

class PanelQuestionController
{
    public function storeQuestion(Request $request, $item_id)
    {
        /** @var $quiz ProductItem **/
        $quiz = ProductItem::query()->findOrFail($item_id);

        /*if(Question::exists($quiz)){
            FlashMessage::warning('آزمون از قبل وجود دارد');
            return ResponseFactory::redirectBack();
        }*/

        $question = Question::new(
            $quiz,
            $request->get('question'),
            $request->get('options') ?? [],
            $request->get('correct_answer_description'),
            DifficultyLevel::from_string($request->get('difficulty_level'))
        );
        $question->save();

        FlashMessage::success('آزمون ایجاد شد');
        return ResponseFactory::redirectBack();
    }

    public function storeQuestionOptions(Request $request, $item_id)
    {
        $quiz = Question::find($request->request->get('quiz_id'));
        $quizOptions = $quiz->options;
        $nextOptionNumber = count($quizOptions) + 1;
        $quiz->options = [
            $nextOptionNumber => [
                'text' => $request->request->get('text'),
                'is_correct' => $request->request->get('is_correct'),
            ],
        ];

        $quiz->save();

        FlashMessage::success('گزینه به آزمون اضافه شد.');
        return ResponseFactory::redirectBack();
    }

    public function form(Request $request, $item_id)
    {
        $productItem = ProductItem::with('product')->find($item_id);
        if (!$productItem) {
            throw CouldNotFindProductItem::withId($item_id);
        }
        $questions = $productItem->quizQuestions()->get();
        return ResponseFactory::view('app.assessment.quiz.question-manager', compact('productItem', 'questions'));
    }

    public function welcome(Request $request, $item_id)
    {
        $quiz = ProductItem::with('product')->find($item_id);
        if (!$quiz) {
            FlashMessage::error('آزمون وجود ندارد');
            return ResponseFactory::redirectBack();
        }

        $questions = $quiz->quizQuestions;
        $answerSheet = AnswerSheet::where('quiz_id', $quiz->id)->first();

        $quizTitle = $quiz->title;
        $firstQuestionId = $questions->first()->id;
        $quizId = $quiz->id;
        if (Carbon::parse($quiz->scheduled_for) > Carbon::now()) {
            $nextSession = $quiz->next();
            return ResponseFactory::view('app.assessment.quiz.welcome', compact('quizTitle', 'firstQuestionId', 'quizId', 'nextSession'));
        }

        if ((!is_null($answerSheet) and QuizProcessor::checkIfQuizIsTerminated($answerSheet))
            or (!is_null($answerSheet) and $answerSheet->isAllQuestionsAnswered())) {
            $result = QuizProcessor::prepareQuizResult($quiz, $answerSheet, $questions);
            return ResponseFactory::view("app.assessment.quiz.result", compact('result'));
        }
        $nextSession = $quiz->next();
        return ResponseFactory::view('app.assessment.quiz.welcome', compact('quizTitle', 'firstQuestionId', 'quizId', 'nextSession'));
    }

    public function screen(Request $request, $item_id, $qid)
    {
        try {
            $quizService = new QuizService($request, $item_id, $qid, AuthService::user_id());
            if ($quizService->answer()) {
                return ResponseFactory::redirect("/app/quiz/{$item_id}/question/{$quizService->getFirstAvailableQuestion()}");
            }
        } catch (QuizIsScheduledException $exception) {
            $quizTitle = $quizService->getQuiz()->title;
            $quizId = $quizService->getQuiz()->id;
            $firstQuestionId = $quizService->getQuestions()->first()->id;

            return ResponseFactory::view('app.assessment.quiz.welcome', compact('quizTitle', 'firstQuestionId', 'quizId'));
        }catch (QuizIsFinishedException $e){
            $result = $quizService->getResult();
            return ResponseFactory::view("app.assessment.quiz.result", compact('result'));
        }catch(QuizTimeExpiredException $e){
            $result = $quizService->getResult();
            return ResponseFactory::view("app.assessment.quiz.result", compact('result'));
        }

        $questionDTO = $quizService->getQuestionDTO();
        $terminatedAt = $quizService->getTerminatedAt();

        return ResponseFactory::view("app.assessment.quiz.screen", compact('questionDTO', 'terminatedAt'));
    }

    public function result(Request $request, $item_id)
    {
        $user = User::find(AuthService::user_id());

        $quiz = ProductItem::with('product')->find($item_id);
        if (!$quiz) {
            throw CouldNotFindProductItem::withId($item_id);
        }

        $questions = $quiz->quizQuestions;

        $answerSheet = AnswerSheet::where('quiz_id', $quiz->id)->first();

        $result = QuizProcessor::prepareQuizResult($quiz, $answerSheet, $questions);

        return ResponseFactory::view("app.assessment.quiz.result", compact('result'));
    }
}
